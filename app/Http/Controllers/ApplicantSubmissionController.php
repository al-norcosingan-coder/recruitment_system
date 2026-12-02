<?php

namespace App\Http\Controllers;

use App\Models\AiMatchResult;
use App\Models\Application;
use App\Models\ApplicationStageHistory;
use App\Models\CandidateProfile;
use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\User;
use App\Support\PortalSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Handles authenticated applicant submissions and HR applicant inspection/matching.
 */
class ApplicantSubmissionController extends Controller
{
    /**
     * Show the applicant recruitment form (requires an applicant account).
     */
    public function create(Request $request): View
    {
        $user = PortalSession::currentUser($request);
        $jobs = $this->sampleJobs();
        $myApplications = $this->loadApplicantSubmissions($request, $user);

        return view('applications.create', [
            'currentUser' => $user,
            'jobs' => $jobs,
            'myApplications' => $myApplications,
            'lastSubmitted' => $request->session()->get('last_submitted'),
        ]);
    }

    /**
     * Store a submitted application for the signed-in applicant.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = PortalSession::currentUser($request);
        $jobs = $this->sampleJobs();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:32'],
            'location' => ['required', 'string', 'max:120'],
            'job_key' => ['required', 'string', 'in:' . implode(',', array_keys($jobs))],
            'headline' => ['nullable', 'string', 'max:140'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:50'],
            'highest_education' => ['nullable', 'string', 'max:120'],
            'skills' => ['nullable', 'string', 'max:500'],
            'summary' => ['nullable', 'string', 'max:1500'],
            'resume' => ['nullable', 'file', 'mimes:pdf,docx', 'max:5120'],
            'privacy_consent' => ['accepted'],
        ], [
            'full_name.required' => 'Please enter your full name.',
            'privacy_consent.accepted' => 'Please agree to the Data Privacy Act (RA 10173) consent notice.',
        ]);

        // Always bind the submission to the signed-in applicant account email and safe defaults when optional fields are omitted.
        $validated['email'] = $user['email'];
        $validated['headline'] = $validated['headline'] ?? null;
        $validated['years_experience'] = $validated['years_experience'] ?? 0;
        $validated['highest_education'] = $validated['highest_education'] ?? 'See attached resume';
        $validated['summary'] = $validated['summary'] ?? null;
        $job = $jobs[$validated['job_key']];
        $skillsList = $this->parseCommaSkills($validated['skills'] ?? '');

        $resumeMeta = null;
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $storedPath = $file->store('resumes');
            $resumeMeta = [
                'original_filename' => $file->getClientOriginalName(),
                'file_path' => $storedPath,
                'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
                'file_size' => $file->getSize() ?: 0,
            ];
        }

        $matchPreview = $this->buildSimulatedMatchPayload($validated, $job, $skillsList, $resumeMeta);
        $savedId = $this->persistIfDatabaseReady($validated, $job, $skillsList, $resumeMeta, $matchPreview);

        $submissionRecord = [
            'id' => $savedId ? (string) $savedId : $matchPreview['meta']['match_id'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'headline' => $validated['headline'] ?: 'Applicant',
            'years_experience' => (int) $validated['years_experience'],
            'highest_education' => $validated['highest_education'],
            'skills' => $skillsList,
            'resume_name' => $resumeMeta['original_filename'] ?? null,
            'job_title' => $job['title'],
            'overall_score' => $matchPreview['scores']['overall'],
            'stage' => 'Submitted',
            'saved_to_db' => $savedId !== null,
            'submitted_at' => now()->format('M d, Y g:i A'),
            'payload' => $matchPreview,
        ];

        $demoList = $request->session()->get('demo_applications', []);
        array_unshift($demoList, $submissionRecord);
        $request->session()->put('demo_applications', array_slice($demoList, 0, 20));
        $request->session()->flash('last_submitted', $submissionRecord);

        return redirect()->route('apply.create');
    }

    /**
     * HR Portal: list all submitted applicants so HR can review and inspect their information.
     */
    public function hrIndex(Request $request): View
    {
        $user = PortalSession::currentUser($request);
        $search = trim((string) $request->query('q', ''));
        $stageFilter = trim((string) $request->query('stage', ''));

        $applicants = $this->loadAllSubmissionsForHr($request);

        if ($search !== '') {
            $needle = strtolower($search);
            $applicants = array_values(array_filter($applicants, function (array $row) use ($needle) {
                return str_contains(strtolower($row['full_name']), $needle)
                    || str_contains(strtolower($row['email']), $needle)
                    || str_contains(strtolower($row['job_title']), $needle);
            }));
        }

        if ($stageFilter !== '') {
            $applicants = array_values(array_filter($applicants, function (array $row) use ($stageFilter) {
                return strtolower($row['stage']) === strtolower($stageFilter);
            }));
        }

        return view('hr.applicants', [
            'currentUser' => $user,
            'applicants' => $applicants,
            'search' => $search,
            'stageFilter' => $stageFilter,
            'dbReady' => PortalSession::databaseReady(),
        ]);
    }

    /**
     * HR Portal: inspect a specific applicant's full details and semantic match breakdown.
     */
    public function hrMatchDetails(Request $request, ?string $id = null): View
    {
        $user = PortalSession::currentUser($request);
        $allApplicants = $this->loadAllSubmissionsForHr($request);

        $selected = null;
        if ($id !== null) {
            foreach ($allApplicants as $entry) {
                if ((string) $entry['id'] === (string) $id) {
                    $selected = $entry;
                    break;
                }
            }
        } elseif (! empty($allApplicants)) {
            $selected = $allApplicants[0];
        }

        $payload = $selected['payload'] ?? $this->defaultSamplePayload();
        $payload['currentUser'] = $user;
        $payload['applicationId'] = $selected['id'] ?? null;
        $payload['currentStage'] = $selected['stage'] ?? 'Submitted';
        $payload['similarCandidates'] = collect($allApplicants)
            ->take(3)
            ->map(fn ($item) => [
                'id' => $item['id'],
                'initials' => $item['payload']['candidate']['initials'] ?? 'AP',
                'name' => $item['full_name'],
                'score' => $item['overall_score'],
            ])
            ->values()
            ->all();

        if (empty($payload['similarCandidates'])) {
            $payload['similarCandidates'] = $this->defaultSamplePayload()['similarCandidates'];
        }

        return view('candidates.match-details', $payload);
    }

    /**
     * HR Portal: record a human review stage decision (Shortlisted, Screening, Rejected).
     */
    public function hrUpdateStage(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'stage' => ['required', 'string', 'in:submitted,screening,shortlisted,interview,rejected'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $user = PortalSession::currentUser($request);
        $stageLabel = ucfirst($validated['stage']);

        if (PortalSession::databaseReady() && ctype_digit($id)) {
            $application = Application::find($id);
            if ($application) {
                $previous = $application->current_stage;
                $application->update([
                    'current_stage' => $validated['stage'],
                    'human_decision_by' => Auth::id(),
                    'human_decision_note' => $validated['note'] ?? "Updated by {$user['name']}.",
                ]);

                ApplicationStageHistory::create([
                    'application_id' => $application->id,
                    'from_stage' => $previous,
                    'to_stage' => $validated['stage'],
                    'changed_by' => Auth::id(),
                    'remarks' => $validated['note'] ?? "Stage updated to {$stageLabel} via HR Match Review.",
                ]);
            }
        }

        $demoList = $request->session()->get('demo_applications', []);
        foreach ($demoList as &$entry) {
            if ((string) ($entry['id'] ?? '') === (string) $id) {
                $entry['stage'] = $stageLabel;
            }
        }
        unset($entry);
        $request->session()->put('demo_applications', $demoList);

        return redirect()
            ->route('hr.match.details', ['id' => $id])
            ->with('hr_status', "Candidate stage updated to \"{$stageLabel}\".");
    }

    private function loadApplicantSubmissions(Request $request, array $user): array
    {
        if (PortalSession::databaseReady() && Auth::check()) {
            $rows = Application::with(['jobPosting', 'matchResult', 'resume'])
                ->where('applicant_id', Auth::id())
                ->latest('applied_at')
                ->get();

            return $rows->map(fn (Application $app) => [
                'id' => (string) $app->id,
                'full_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'job_title' => $app->jobPosting->title ?? 'Honda Position',
                'overall_score' => (int) round($app->matchResult->overall_score ?? 0),
                'stage' => ucfirst($app->current_stage),
                'resume_name' => $app->resume->original_filename ?? null,
                'submitted_at' => optional($app->applied_at)->format('M d, Y g:i A') ?? '',
            ])->all();
        }

        $email = strtolower($user['email']);

        return array_values(array_filter(
            $request->session()->get('demo_applications', []),
            fn (array $row) => strtolower($row['email'] ?? '') === $email
        ));
    }

    private function loadAllSubmissionsForHr(Request $request): array
    {
        if (PortalSession::databaseReady()) {
            $rows = Application::with(['applicant.candidateProfile', 'jobPosting', 'resume', 'matchResult'])
                ->latest('applied_at')
                ->get();

            return $rows->map(function (Application $app) {
                $applicant = $app->applicant;
                $profile = $applicant?->candidateProfile;
                $job = $app->jobPosting;
                $match = $app->matchResult;

                $skills = $profile?->skills ?? [];
                $matched = $match?->matched_skills ?? [];
                $missing = $match?->missing_skills ?? [];

                $skillsOverlap = [];
                foreach ($matched as $skill) {
                    $skillsOverlap[] = ['name' => $skill, 'score' => 100];
                }
                foreach ($missing as $skill) {
                    $skillsOverlap[] = ['name' => $skill, 'score' => 0];
                }

                $initials = collect(preg_split('/\s+/', trim($applicant->name ?? 'AP')))
                    ->filter()->take(2)->map(fn ($p) => strtoupper(substr($p, 0, 1)))->implode('') ?: 'AP';

                $overall = (int) round($match->overall_score ?? 0);
                $skillsScore = (int) round($match->skills_score ?? 0);
                $expScore = (int) round($match->experience_score ?? 0);
                $eduScore = (int) round($match->education_score ?? 80);

                $payload = [
                    'candidate' => [
                        'initials' => $initials,
                        'name' => $applicant->name ?? 'Applicant',
                        'role' => $profile?->headline ?: 'Applicant',
                        'experience' => ($profile?->years_experience ?? 0) . ' yrs',
                        'location' => $profile?->location ?? 'Philippines',
                        'email' => $applicant->email ?? '',
                        'phone' => $profile?->phone ?? 'N/A',
                        'linkedin' => 'Submitted via Honda Portal',
                        'github' => $app->resume?->original_filename ?? 'No resume uploaded',
                    ],
                    'job' => [
                        'title' => $job?->title ?? 'Honda Opening',
                        'location' => $job?->location ?? 'Philippines',
                        'posted_at' => optional($job?->published_at)->format('M d, Y') ?? 'Nov 2026',
                        'summary' => $job?->description ?? '',
                        'requirements' => $job?->required_skills ?? [],
                    ],
                    'meta' => [
                        'matched_on' => optional($match?->screened_at)->format('M d, Y \a\t g:i A') ?? now()->format('M d, Y'),
                        'model' => 'Simulated Semantic Scorer',
                        'similarity' => 'Weighted Skill + Profile Match',
                        'threshold' => '70%',
                        'match_id' => 'app_' . $app->id,
                    ],
                    'scores' => [
                        'overall' => $overall,
                        'bars' => [
                            ['label' => 'Skills', 'desc' => 'Technical and tool-based capabilities', 'value' => $skillsScore],
                            ['label' => 'Experience', 'desc' => 'Years and depth of relevant experience', 'value' => $expScore],
                            ['label' => 'Domain', 'desc' => 'Honda role & workflow alignment', 'value' => $eduScore],
                        ],
                    ],
                    'detailedBreakdown' => [
                        [
                            'badge' => '</>',
                            'category' => 'Skills',
                            'criteria' => 'Alignment with core required skills listed in the Honda JD.',
                            'strengths' => array_slice($matched ?: $skills, 0, 3) ?: ['Profile Submitted'],
                            'extra' => count($skills) > 3 ? '+' . (count($skills) - 3) . ' more' : null,
                            'score' => $skillsScore,
                            'rating' => $skillsScore >= 85 ? 'Excellent' : 'Good',
                        ],
                        [
                            'badge' => 'EXP',
                            'category' => 'Experience',
                            'criteria' => 'Years of experience compared against role baseline.',
                            'strengths' => [($profile?->years_experience ?? 0) . ' yrs experience'],
                            'extra' => null,
                            'score' => $expScore,
                            'rating' => $expScore >= 85 ? 'Excellent' : 'Good',
                        ],
                        [
                            'badge' => 'EDU',
                            'category' => 'Education',
                            'criteria' => 'Educational background relevance.',
                            'strengths' => [$profile?->highest_education ?? 'Not specified'],
                            'extra' => null,
                            'score' => $eduScore,
                            'rating' => $eduScore >= 85 ? 'Very Good' : 'Good',
                        ],
                    ],
                    'reasons' => $match?->explanation_summary
                        ? array_filter(array_map('trim', explode('.', $match->explanation_summary)))
                        : ['Application submitted for HR screening review.'],
                    'skillsOverlap' => $skillsOverlap,
                    'similarCandidates' => [],
                ];

                return [
                    'id' => (string) $app->id,
                    'full_name' => $applicant->name ?? 'Applicant',
                    'email' => $applicant->email ?? '',
                    'phone' => $profile?->phone ?? '',
                    'location' => $profile?->location ?? '',
                    'headline' => $profile?->headline ?? '',
                    'years_experience' => $profile?->years_experience ?? 0,
                    'highest_education' => $profile?->highest_education ?? '',
                    'skills' => $skills,
                    'resume_name' => $app->resume?->original_filename,
                    'job_title' => $job?->title ?? 'Honda Position',
                    'overall_score' => $overall,
                    'stage' => ucfirst($app->current_stage),
                    'submitted_at' => optional($app->applied_at)->format('M d, Y g:i A') ?? '',
                    'payload' => $payload,
                ];
            })->all();
        }

        return $request->session()->get('demo_applications', []);
    }

    private function persistIfDatabaseReady(
        array $validated,
        array $job,
        array $skillsList,
        ?array $resumeMeta,
        array $matchPreview
    ): ?int {
        try {
            if (! PortalSession::databaseReady() || ! Auth::check()) {
                return null;
            }

            return DB::transaction(function () use ($validated, $job, $skillsList, $resumeMeta, $matchPreview) {
                $applicant = Auth::user();
                if ($applicant->name !== $validated['full_name']) {
                    $applicant->update(['name' => $validated['full_name']]);
                }

                CandidateProfile::updateOrCreate(
                    ['user_id' => $applicant->id],
                    [
                        'phone' => $validated['phone'],
                        'location' => $validated['location'],
                        'headline' => $validated['headline'] ?: $job['title'] . ' Applicant',
                        'years_experience' => (int) $validated['years_experience'],
                        'highest_education' => $validated['highest_education'],
                        'skills' => $skillsList,
                        'summary' => $validated['summary'] ?? null,
                    ]
                );

                $hrOwner = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_HR_RECRUITER])->first()
                    ?? User::firstOrCreate(
                        ['email' => 'hr@honda-ats.test'],
                        [
                            'name' => 'Honda HR Recruiter',
                            'role' => User::ROLE_HR_RECRUITER,
                            'is_active' => true,
                            'password' => Hash::make(Str::random(24)),
                        ]
                    );

                $jobPosting = JobPosting::firstOrCreate(
                    ['title' => $job['title']],
                    [
                        'created_by' => $hrOwner->id,
                        'department' => $job['department'],
                        'employment_type' => 'full-time',
                        'location' => $job['location'],
                        'description' => $job['summary'],
                        'required_skills' => $job['required_skills'],
                        'min_experience_years' => $job['min_experience'],
                        'education_requirement' => $job['education'],
                        'status' => JobPosting::STATUS_PUBLISHED,
                        'published_at' => now(),
                    ]
                );

                $resume = null;
                if ($resumeMeta) {
                    $resume = Resume::create([
                        'user_id' => $applicant->id,
                        'original_filename' => $resumeMeta['original_filename'],
                        'file_path' => $resumeMeta['file_path'],
                        'mime_type' => $resumeMeta['mime_type'],
                        'file_size' => $resumeMeta['file_size'],
                        'parsed_skills' => $skillsList,
                        'parse_status' => Resume::PARSE_PARSED,
                    ]);
                }

                $application = Application::updateOrCreate(
                    [
                        'job_posting_id' => $jobPosting->id,
                        'applicant_id' => $applicant->id,
                    ],
                    [
                        'resume_id' => $resume?->id,
                        'current_stage' => Application::STAGE_SUBMITTED,
                        'applied_at' => now(),
                    ]
                );

                ApplicationStageHistory::create([
                    'application_id' => $application->id,
                    'from_stage' => null,
                    'to_stage' => Application::STAGE_SUBMITTED,
                    'changed_by' => $applicant->id,
                    'remarks' => 'Online application submitted by authenticated applicant.',
                ]);

                $bars = collect($matchPreview['scores']['bars'])->keyBy('label');
                AiMatchResult::updateOrCreate(
                    ['application_id' => $application->id],
                    [
                        'overall_score' => $matchPreview['scores']['overall'],
                        'skills_score' => $bars->get('Skills')['value'] ?? 0,
                        'experience_score' => $bars->get('Experience')['value'] ?? 0,
                        'education_score' => $matchPreview['detailedBreakdown'][3]['score'] ?? 80,
                        'matched_skills' => collect($matchPreview['skillsOverlap'])->where('score', '>', 0)->pluck('name')->values()->all(),
                        'missing_skills' => collect($matchPreview['skillsOverlap'])->where('score', 0)->pluck('name')->values()->all(),
                        'explanation_summary' => implode(' ', $matchPreview['reasons']),
                        'scoring_mode' => AiMatchResult::MODE_SIMULATED,
                        'screened_at' => now(),
                    ]
                );

                return $application->id;
            });
        } catch (Throwable) {
            return null;
        }
    }

    private function buildSimulatedMatchPayload(array $validated, array $job, array $skillsList, ?array $resumeMeta): array
    {
        $required = $job['required_skills'];
        $lowerCandidateSkills = array_map('strtolower', $skillsList);

        $skillsOverlap = [];
        $matchedCount = 0;

        foreach ($required as $reqSkill) {
            $reqLower = strtolower($reqSkill);
            $matched = false;
            foreach ($lowerCandidateSkills as $candidateSkill) {
                if (str_contains($candidateSkill, $reqLower) || str_contains($reqLower, $candidateSkill)) {
                    $matched = true;
                    break;
                }
            }

            if ($matched) {
                $matchedCount++;
            }

            $skillsOverlap[] = [
                'name' => $reqSkill,
                'score' => $matched ? 100 : 0,
            ];
        }

        $totalReq = max(count($required), 1);
        $skillsScore = (int) min(98, max(45, round(($matchedCount / $totalReq) * 85) + ($skillsList ? 15 : 0)));
        $expYears = (int) $validated['years_experience'];
        $minExp = max($job['min_experience'], 1);
        $expScore = (int) min(96, max(50, round(min(1, $expYears / $minExp) * 90)));
        $domainScore = $resumeMeta ? 86 : 78;
        $eduScore = str_contains(strtolower($validated['highest_education']), 'bachelor')
            || str_contains(strtolower($validated['highest_education']), 'master')
            || str_contains(strtolower($validated['highest_education']), 'bs')
            ? 88
            : 76;
        $overall = (int) round(($skillsScore * 0.50) + ($expScore * 0.30) + ($domainScore * 0.20));

        $ratingLabel = fn (int $score): string => match (true) {
            $score >= 88 => 'Excellent',
            $score >= 75 => 'Very Good',
            default => 'Fair',
        };

        $matchedTags = collect($skillsOverlap)->where('score', '>', 0)->pluck('name')->take(3)->values()->all();
        if (empty($matchedTags)) {
            $matchedTags = array_slice($skillsList, 0, 3) ?: ['Profile Submitted'];
        }

        $initials = collect(preg_split('/\s+/', trim($validated['full_name'])))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('') ?: 'AP';

        return [
            'candidate' => [
                'initials' => $initials,
                'name' => $validated['full_name'],
                'role' => $validated['headline'] ?: 'Applicant',
                'experience' => $expYears . ' yrs',
                'location' => $validated['location'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'linkedin' => 'Submitted via Honda Portal',
                'github' => $resumeMeta['original_filename'] ?? 'No resume file attached yet',
            ],
            'job' => $job,
            'meta' => [
                'matched_on' => now()->format('M d, Y \a\t g:i A'),
                'model' => 'Simulated Semantic Scorer',
                'similarity' => 'Weighted Skill + Profile Match',
                'threshold' => '70%',
                'match_id' => 'match_hnd_' . Str::lower(Str::random(8)),
            ],
            'scores' => [
                'overall' => $overall,
                'bars' => [
                    ['label' => 'Skills', 'desc' => 'Technical and tool-based capabilities', 'value' => $skillsScore],
                    ['label' => 'Experience', 'desc' => 'Years and depth of relevant experience', 'value' => $expScore],
                    ['label' => 'Domain', 'desc' => 'Honda role & workflow alignment', 'value' => $domainScore],
                ],
            ],
            'detailedBreakdown' => [
                [
                    'badge' => '</>',
                    'category' => 'Skills',
                    'criteria' => 'Alignment with core required skills listed in the Honda JD.',
                    'strengths' => $matchedTags,
                    'extra' => count($skillsList) > 3 ? '+' . (count($skillsList) - 3) . ' more' : null,
                    'score' => $skillsScore,
                    'rating' => $ratingLabel($skillsScore),
                ],
                [
                    'badge' => 'EXP',
                    'category' => 'Experience',
                    'criteria' => 'Years of experience compared against role baseline.',
                    'strengths' => [$expYears . ' yrs experience'],
                    'extra' => null,
                    'score' => $expScore,
                    'rating' => $ratingLabel($expScore),
                ],
                [
                    'badge' => 'DOM',
                    'category' => 'Domain',
                    'criteria' => 'Profile summary & submitted resume completeness.',
                    'strengths' => [$resumeMeta ? 'Resume Attached' : 'Profile Summary'],
                    'extra' => null,
                    'score' => $domainScore,
                    'rating' => $ratingLabel($domainScore),
                ],
                [
                    'badge' => 'EDU',
                    'category' => 'Education',
                    'criteria' => 'Educational background relevance.',
                    'strengths' => [$validated['highest_education']],
                    'extra' => null,
                    'score' => $eduScore,
                    'rating' => $ratingLabel($eduScore),
                ],
            ],
            'reasons' => [
                "Submitted application for {$job['title']} by {$validated['full_name']}.",
                $matchedCount > 0
                    ? "Matched {$matchedCount} of {$totalReq} core skills listed in the job requirements."
                    : 'Candidate skills provided for HR & hiring manager screening review.',
                "Reported {$expYears} year(s) of experience against {$job['min_experience']}+ year(s) target.",
                $resumeMeta
                    ? "Uploaded digital resume ({$resumeMeta['original_filename']}) ready for NLP parsing."
                    : 'Resume upload skipped in quick UI demo; profile fields used for preview scoring.',
            ],
            'skillsOverlap' => $skillsOverlap,
            'similarCandidates' => [],
        ];
    }

    private function parseCommaSkills(string $rawSkills): array
    {
        return collect(explode(',', $rawSkills))
            ->map(fn ($skill) => trim($skill))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function sampleJobs(): array
    {
        if (PortalSession::databaseReady()) {
            $dbJobs = JobPosting::where('status', JobPosting::STATUS_PUBLISHED)
                ->orderBy('id')
                ->get();

            if ($dbJobs->isNotEmpty()) {
                $mapped = [];
                foreach ($dbJobs as $job) {
                    $skills = $job->required_skills ?: ['Laravel', 'PHP', 'MySQL'];
                    $mapped['job_' . $job->id] = [
                        'title' => $job->title,
                        'department' => $job->department ?? 'Honda Operations',
                        'location' => $job->location ?? 'Philippines',
                        'posted_at' => optional($job->published_at ?? $job->created_at)->format('M d, Y') ?? 'Nov 2026',
                        'min_experience' => $job->min_experience_years ?? 1,
                        'education' => $job->education_requirement ?? 'College Graduate / IT Diploma',
                        'summary' => $job->description,
                        'required_skills' => $skills,
                        'requirements' => array_map(fn ($s) => "Proficiency in {$s}", array_slice($skills, 0, 5)),
                    ];
                }

                return $mapped;
            }
        }

        return [
            'telematics_engineer' => [
                'title' => 'Automotive Systems & Telematics Engineer',
                'department' => 'Connected Mobility & IT',
                'location' => 'Sta. Rosa, Laguna / Davao',
                'posted_at' => 'Nov 20, 2026',
                'min_experience' => 3,
                'education' => 'BS Information Technology / Computer Engineering',
                'summary' => 'Design and scale connected-vehicle APIs, dealership diagnostics portals, and telemetry pipelines for Honda Philippines.',
                'required_skills' => ['Laravel', 'PHP', 'Python', 'MySQL', 'REST APIs', 'Redis', 'Docker', 'IoT'],
                'requirements' => [
                    '3+ years of backend & API engineering experience',
                    'Strong PHP (Laravel), Python, and RESTful API design',
                    'Experience with MySQL, PostgreSQL, and Redis',
                    'Telemetry / IoT event processing & queue workers',
                    'Docker, CI/CD, and cloud infrastructure familiarity',
                ],
            ],
            'service_diagnostics' => [
                'title' => 'Dealership Service & Diagnostics Specialist',
                'department' => 'After-Sales & Service Operations',
                'location' => 'Davao City Dealership Hub',
                'posted_at' => 'Nov 24, 2026',
                'min_experience' => 2,
                'education' => 'Diploma / BS Automotive or Mechanical Technology',
                'summary' => 'Lead electronic vehicle diagnostics, Honda Service Information System reporting, and warranty quality checks.',
                'required_skills' => ['Diagnostics', 'OBD-II', 'Automotive Electronics', 'Quality Inspection', 'Customer Service', 'Reporting'],
                'requirements' => [
                    '2+ years in automotive servicing or dealership diagnostics',
                    'Proficiency with OBD-II scanners and ECU troubleshooting',
                    'Strong technical reporting and customer communication',
                    'Familiarity with Honda safety and service standards',
                ],
            ],
            'honda_connect_dev' => [
                'title' => 'Web Systems Developer (Honda Connect Portal)',
                'department' => 'Digital Transformation',
                'location' => 'Hybrid — Davao / Manila',
                'posted_at' => 'Nov 26, 2026',
                'min_experience' => 2,
                'education' => 'Diploma in IT / BS Computer Science',
                'summary' => 'Build and maintain dealer scheduling, customer appointment workflows, and internal analytics dashboards.',
                'required_skills' => ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'JavaScript', 'Git'],
                'requirements' => [
                    '2+ years building PHP / Laravel web applications',
                    'Database design with MySQL and query optimization',
                    'Modern responsive UI with Tailwind CSS & Blade',
                    'Clean Git workflow and API integration experience',
                ],
            ],
        ];
    }

    private function defaultSamplePayload(): array
    {
        $job = $this->sampleJobs()['telematics_engineer'];

        return [
            'candidate' => [
                'initials' => 'AC',
                'name' => 'Alnor Cosingan',
                'role' => 'Sr. Backend & Telematics Eng.',
                'experience' => '5 yrs',
                'location' => 'Davao City, Philippines',
                'email' => 'alnor.cosingan@mail.com',
                'phone' => '+63 917 555 0148',
                'linkedin' => 'linkedin.com/in/alnorcosingan-dev',
                'github' => 'github.com/alnorcosingan-eng',
            ],
            'job' => $job,
            'meta' => [
                'matched_on' => 'Nov 30, 2026 at 5:15 PM',
                'model' => 'SBERT (all-MiniLM-L6-v2)',
                'similarity' => 'Cosine Similarity',
                'threshold' => '70%',
                'match_id' => 'match_hnd_9f3a2b1c',
            ],
            'scores' => [
                'overall' => 92,
                'bars' => [
                    ['label' => 'Skills', 'desc' => 'Technical and tool-based capabilities', 'value' => 96],
                    ['label' => 'Experience', 'desc' => 'Years and depth of relevant experience', 'value' => 90],
                    ['label' => 'Domain', 'desc' => 'Automotive & telemetry domain alignment', 'value' => 88],
                ],
            ],
            'detailedBreakdown' => [
                [
                    'badge' => '</>',
                    'category' => 'Skills',
                    'criteria' => 'Programming languages, frameworks, databases, cloud & APIs.',
                    'strengths' => ['Laravel', 'Python', 'MySQL'],
                    'extra' => '+7 more',
                    'score' => 96,
                    'rating' => 'Excellent',
                ],
                [
                    'badge' => 'EXP',
                    'category' => 'Experience',
                    'criteria' => 'Years of experience and relevance to Honda engineering.',
                    'strengths' => ['5+ years', 'Backend APIs', 'Telemetry'],
                    'extra' => '+2 more',
                    'score' => 90,
                    'rating' => 'Excellent',
                ],
                [
                    'badge' => 'DOM',
                    'category' => 'Domain',
                    'criteria' => 'Automotive diagnostics, fleet APIs, and scalable systems.',
                    'strengths' => ['Connected Fleet', 'REST APIs', 'Queues'],
                    'extra' => '+2 more',
                    'score' => 88,
                    'rating' => 'Very Good',
                ],
                [
                    'badge' => 'EDU',
                    'category' => 'Education',
                    'criteria' => 'Educational background relevance to IT/Engineering.',
                    'strengths' => ['BS Information Technology'],
                    'extra' => null,
                    'score' => 82,
                    'rating' => 'Good',
                ],
            ],
            'reasons' => [
                'Strong overlap in core stack (Laravel PHP, Python, MySQL, Redis)',
                'Proven experience scaling high-throughput RESTful APIs and job queues',
                'Hands-on work with vehicle telemetry ingestion and real-time diagnostics',
                'Clean containerized deployment background using Docker and Linux',
                'Strong alignment with Honda dealership & connected-service workflows',
            ],
            'skillsOverlap' => [
                ['name' => 'Laravel / PHP', 'score' => 100],
                ['name' => 'Python', 'score' => 100],
                ['name' => 'MySQL / SQL', 'score' => 100],
                ['name' => 'RESTful APIs', 'score' => 95],
                ['name' => 'Redis / Queues', 'score' => 90],
                ['name' => 'Docker', 'score' => 85],
                ['name' => 'Telematics / IoT', 'score' => 80],
                ['name' => 'System Design', 'score' => 80],
                ['name' => 'CAN-Bus Protocol', 'score' => 60],
                ['name' => 'Kubernetes', 'score' => 0],
            ],
            'similarCandidates' => [
                ['id' => null, 'initials' => 'JR', 'name' => 'J. Reyes', 'score' => 89],
                ['id' => null, 'initials' => 'AL', 'name' => 'A. Lim', 'score' => 87],
                ['id' => null, 'initials' => 'CD', 'name' => 'C. Dela Cruz', 'score' => 85],
            ],
        ];
    }
}
