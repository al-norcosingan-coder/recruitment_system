<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Interview;
use App\Models\JobPosting;
use App\Models\User;
use App\Support\PortalSession;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Handles the complete Capstone UI/UX module pages (Dashboard, Jobs, Interviews, Reports, Settings)
 * backed by MySQL when connected and automatically falling back to Demo Session when offline.
 */
class FrontendModulesController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = PortalSession::currentUser($request);
        $jobs = $this->getJobs($request);
        $interviews = $this->getInterviews($request);
        $submissions = $this->getAllApplicants($request);
        $toggles = $this->getToggles($request);

        $activeJobs = count(array_filter($jobs, fn ($j) => $j['status'] === 'Published'));
        $avgScore = count($submissions) > 0
            ? (int) round(array_sum(array_column($submissions, 'overall_score')) / count($submissions))
            : 88;
        $shortlistedCount = count(array_filter($submissions, fn ($s) => strtolower($s['stage']) === 'shortlisted'));

        return view('hr.dashboard', [
            'currentUser' => $user,
            'dbReady' => PortalSession::databaseReady(),
            'stats' => [
                'total_applicants' => count($submissions),
                'active_jobs' => $activeJobs,
                'avg_match' => $avgScore,
                'shortlisted' => $shortlistedCount,
                'interviews_scheduled' => count($interviews),
            ],
            'recentApplicants' => array_slice($submissions, 0, 4),
            'jobs' => array_slice($jobs, 0, 4),
            'toggles' => $toggles,
        ]);
    }

    public function publicJobs(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $dept = trim((string) $request->query('dept', ''));

        $jobs = array_values(array_filter($this->getJobs($request), fn ($j) => $j['status'] === 'Published'));

        if ($search !== '') {
            $needle = strtolower($search);
            $jobs = array_values(array_filter($jobs, fn ($j) =>
                str_contains(strtolower($j['title']), $needle)
                || str_contains(strtolower($j['department']), $needle)
                || str_contains(strtolower($j['skills']), $needle)
            ));
        }

        if ($dept !== '') {
            $jobs = array_values(array_filter($jobs, fn ($j) => strcasecmp($j['department'], $dept) === 0));
        }

        return view('jobs.public', [
            'currentUser' => PortalSession::currentUser($request),
            'jobs' => $jobs,
            'search' => $search,
            'dept' => $dept,
        ]);
    }

    public function jobsIndex(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $jobs = $this->getJobs($request);

        if ($search !== '') {
            $needle = strtolower($search);
            $jobs = array_values(array_filter($jobs, fn ($j) =>
                str_contains(strtolower($j['title']), $needle)
                || str_contains(strtolower($j['department']), $needle)
                || str_contains(strtolower($j['location']), $needle)
            ));
        }

        if ($statusFilter !== '') {
            $jobs = array_values(array_filter($jobs, fn ($j) => strcasecmp($j['status'], $statusFilter) === 0));
        }

        return view('hr.jobs', [
            'currentUser' => PortalSession::currentUser($request),
            'jobs' => $jobs,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'toggles' => $this->getToggles($request),
        ]);
    }

    public function jobsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'department' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:120'],
            'employment_type' => ['required', 'string', 'max:50'],
            'min_experience' => ['required', 'integer', 'min:0', 'max:30'],
            'skills' => ['required', 'string', 'max:300'],
            'status' => ['required', 'string', 'in:Published,Draft,Closed'],
        ]);

        $skillsArray = array_values(array_filter(array_map('trim', explode(',', $validated['skills']))));

        if (PortalSession::databaseReady()) {
            $creatorId = Auth::id() ?? User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_HR_RECRUITER])->value('id') ?? User::value('id');
            JobPosting::create([
                'created_by' => $creatorId,
                'title' => $validated['title'],
                'department' => $validated['department'],
                'employment_type' => $validated['employment_type'],
                'location' => $validated['location'],
                'description' => "Honda Philippines recruitment requisition for {$validated['title']}.",
                'required_skills' => $skillsArray,
                'min_experience_years' => (int) $validated['min_experience'],
                'status' => strtolower($validated['status']),
                'published_at' => $validated['status'] === 'Published' ? now() : null,
            ]);

            return redirect()->route('hr.jobs.index')->with('module_status', "Job posting \"{$validated['title']}\" saved to MySQL.");
        }

        $jobs = $this->getJobs($request);
        array_unshift($jobs, [
            'id' => 'job_' . Str::lower(Str::random(6)),
            'title' => $validated['title'],
            'department' => $validated['department'],
            'location' => $validated['location'],
            'employment_type' => $validated['employment_type'],
            'min_experience' => (int) $validated['min_experience'],
            'skills' => $validated['skills'],
            'status' => $validated['status'],
            'applicants_count' => 0,
            'posted_at' => now()->format('M d, Y'),
        ]);

        $request->session()->put('demo_jobs', $jobs);

        return redirect()->route('hr.jobs.index')->with('module_status', "Job posting \"{$validated['title']}\" added (UI Demo).");
    }

    public function jobsUpdate(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'department' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:120'],
            'status' => ['required', 'string', 'in:Published,Draft,Closed'],
            'skills' => ['required', 'string', 'max:300'],
        ]);

        if (PortalSession::databaseReady() && ctype_digit($id)) {
            $job = JobPosting::find($id);
            if ($job) {
                $skillsArray = array_values(array_filter(array_map('trim', explode(',', $validated['skills']))));
                $job->update([
                    'title' => $validated['title'],
                    'department' => $validated['department'],
                    'location' => $validated['location'],
                    'required_skills' => $skillsArray,
                    'status' => strtolower($validated['status']),
                    'published_at' => $validated['status'] === 'Published' ? ($job->published_at ?? now()) : $job->published_at,
                ]);
            }

            return redirect()->route('hr.jobs.index')->with('module_status', "Job posting \"{$validated['title']}\" updated in MySQL.");
        }

        $jobs = $this->getJobs($request);
        foreach ($jobs as &$job) {
            if ($job['id'] === $id) {
                $job['title'] = $validated['title'];
                $job['department'] = $validated['department'];
                $job['location'] = $validated['location'];
                $job['status'] = $validated['status'];
                $job['skills'] = $validated['skills'];
            }
        }
        unset($job);

        $request->session()->put('demo_jobs', $jobs);

        return redirect()->route('hr.jobs.index')->with('module_status', "Job posting \"{$validated['title']}\" updated.");
    }

    public function jobsToggleStatus(Request $request, string $id): RedirectResponse
    {
        if (PortalSession::databaseReady() && ctype_digit($id)) {
            $job = JobPosting::find($id);
            if ($job) {
                $newStatus = $job->status === JobPosting::STATUS_PUBLISHED
                    ? JobPosting::STATUS_CLOSED
                    : JobPosting::STATUS_PUBLISHED;
                $job->update([
                    'status' => $newStatus,
                    'published_at' => $newStatus === JobPosting::STATUS_PUBLISHED ? ($job->published_at ?? now()) : $job->published_at,
                ]);
            }

            return redirect()->route('hr.jobs.index')->with('module_status', 'Job visibility status updated in MySQL.');
        }

        $jobs = $this->getJobs($request);
        foreach ($jobs as &$job) {
            if ($job['id'] === $id) {
                $job['status'] = $job['status'] === 'Published' ? 'Closed' : 'Published';
            }
        }
        unset($job);

        $request->session()->put('demo_jobs', $jobs);

        return redirect()->route('hr.jobs.index')->with('module_status', 'Job visibility status toggled.');
    }

    public function jobsDelete(Request $request, string $id): RedirectResponse
    {
        if (PortalSession::databaseReady() && ctype_digit($id)) {
            JobPosting::where('id', $id)->delete();

            return redirect()->route('hr.jobs.index')->with('module_status', 'Job posting archived from MySQL.');
        }

        $jobs = array_values(array_filter($this->getJobs($request), fn ($j) => $j['id'] !== $id));
        $request->session()->put('demo_jobs', $jobs);

        return redirect()->route('hr.jobs.index')->with('module_status', 'Job posting removed from UI demo list.');
    }

    public function interviewsIndex(Request $request): View
    {
        return view('hr.interviews', [
            'currentUser' => PortalSession::currentUser($request),
            'interviews' => $this->getInterviews($request),
            'applicants' => $this->getAllApplicants($request),
            'toggles' => $this->getToggles($request),
        ]);
    }

    public function interviewsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:140'],
            'scheduled_at' => ['required', 'string', 'max:60'],
            'mode' => ['required', 'string', 'in:Onsite,Online'],
            'interviewer' => ['required', 'string', 'max:100'],
            'location_or_link' => ['required', 'string', 'max:180'],
        ]);

        if (PortalSession::databaseReady()) {
            $application = Application::whereHas('applicant', function ($q) use ($validated) {
                $q->where('name', 'like', '%' . $validated['applicant_name'] . '%');
            })->first() ?? Application::first();

            if ($application) {
                try {
                    $dt = Carbon::parse(str_replace('•', '', $validated['scheduled_at']));
                } catch (\Throwable) {
                    $dt = now()->addDays(2)->setTime(10, 0);
                }

                $interviewerId = User::where('name', 'like', '%' . $validated['interviewer'] . '%')->value('id')
                    ?? Auth::id();

                Interview::create([
                    'application_id' => $application->id,
                    'interviewer_id' => $interviewerId,
                    'scheduled_at' => $dt,
                    'mode' => strtolower($validated['mode']),
                    'location_or_link' => $validated['location_or_link'],
                    'status' => Interview::STATUS_SCHEDULED,
                ]);

                return redirect()->route('hr.interviews.index')
                    ->with('module_status', "Interview saved to MySQL for {$validated['applicant_name']}.");
            }
        }

        $interviews = $this->getInterviews($request);
        array_unshift($interviews, [
            'id' => 'int_' . Str::lower(Str::random(5)),
            'applicant_name' => $validated['applicant_name'],
            'job_title' => $validated['job_title'],
            'scheduled_at' => $validated['scheduled_at'],
            'mode' => $validated['mode'],
            'interviewer' => $validated['interviewer'],
            'location_or_link' => $validated['location_or_link'],
            'status' => 'Scheduled',
            'scorecard' => 'Pending Evaluation',
        ]);

        $request->session()->put('demo_interviews', $interviews);

        return redirect()->route('hr.interviews.index')
            ->with('module_status', "Interview scheduled for {$validated['applicant_name']}.");
    }

    public function reportsIndex(Request $request): View
    {
        $applicants = $this->getAllApplicants($request);

        return view('hr.reports', [
            'currentUser' => PortalSession::currentUser($request),
            'applicants' => $applicants,
            'jobs' => $this->getJobs($request),
            'toggles' => $this->getToggles($request),
        ]);
    }

    public function settingsIndex(Request $request): View
    {
        return view('hr.settings', [
            'currentUser' => PortalSession::currentUser($request),
            'toggles' => $this->getToggles($request),
        ]);
    }

    public function settingsToggle(Request $request): RedirectResponse
    {
        $key = (string) $request->input('toggle_key', '');
        $toggles = $this->getToggles($request);

        if (isset($toggles[$key]) && $toggles[$key]['functional'] === true) {
            $toggles[$key]['enabled'] = ! $toggles[$key]['enabled'];
            $request->session()->put('demo_toggles', $toggles);

            return back()->with('module_status', "{$toggles[$key]['label']} switched " . ($toggles[$key]['enabled'] ? 'ON' : 'OFF') . ' (Simulated UI).');
        }

        return back();
    }

    private function getJobs(Request $request): array
    {
        if (PortalSession::databaseReady()) {
            return JobPosting::withCount('applications')
                ->orderByDesc('id')
                ->get()
                ->map(fn (JobPosting $job) => [
                    'id' => (string) $job->id,
                    'title' => $job->title,
                    'department' => $job->department ?? 'Honda Operations',
                    'location' => $job->location ?? 'Philippines',
                    'employment_type' => $job->employment_type ?? 'Full-Time',
                    'min_experience' => $job->min_experience_years ?? 0,
                    'skills' => implode(', ', $job->required_skills ?? []),
                    'status' => ucfirst($job->status),
                    'applicants_count' => $job->applications_count ?? 0,
                    'posted_at' => optional($job->published_at ?? $job->created_at)->format('M d, Y') ?? 'Draft',
                ])
                ->all();
        }

        if (! $request->session()->has('demo_jobs')) {
            $request->session()->put('demo_jobs', [
                [
                    'id' => 'job_1',
                    'title' => 'Connected Vehicle Systems Engineer',
                    'department' => 'Engineering & Telematics',
                    'location' => 'Santa Rosa, Laguna (Hybrid)',
                    'employment_type' => 'Full-Time',
                    'min_experience' => 3,
                    'skills' => 'Python, FastAPI, Docker, AWS, CAN-Bus, REST APIs',
                    'status' => 'Published',
                    'applicants_count' => 14,
                    'posted_at' => 'Nov 24, 2026',
                ],
                [
                    'id' => 'job_2',
                    'title' => 'Senior Full-Stack Laravel Developer',
                    'department' => 'Enterprise IT & Dealer Systems',
                    'location' => 'Davao City / Makati (Hybrid)',
                    'employment_type' => 'Full-Time',
                    'min_experience' => 2,
                    'skills' => 'PHP, Laravel, MySQL, Tailwind CSS, REST APIs, Git',
                    'status' => 'Published',
                    'applicants_count' => 22,
                    'posted_at' => 'Nov 26, 2026',
                ],
                [
                    'id' => 'job_3',
                    'title' => 'AI & NLP Recruitment Data Analyst',
                    'department' => 'People Analytics & HR Tech',
                    'location' => 'BGC, Taguig City',
                    'employment_type' => 'Full-Time',
                    'min_experience' => 2,
                    'skills' => 'Python, Sentence-BERT, Scikit-learn, SQL, PowerBI',
                    'status' => 'Published',
                    'applicants_count' => 9,
                    'posted_at' => 'Nov 28, 2026',
                ],
                [
                    'id' => 'job_4',
                    'title' => 'Automotive Quality Assurance Specialist',
                    'department' => 'Manufacturing Operations',
                    'location' => 'Santa Rosa Plant, Laguna',
                    'employment_type' => 'Contract',
                    'min_experience' => 1,
                    'skills' => 'ISO 9001, Quality Audit, Root Cause Analysis, Excel',
                    'status' => 'Draft',
                    'applicants_count' => 0,
                    'posted_at' => 'Nov 30, 2026',
                ],
            ]);
        }

        return $request->session()->get('demo_jobs', []);
    }

    private function getInterviews(Request $request): array
    {
        if (PortalSession::databaseReady()) {
            return Interview::with(['application.applicant', 'application.jobPosting', 'interviewer'])
                ->orderByDesc('scheduled_at')
                ->get()
                ->map(fn (Interview $int) => [
                    'id' => (string) $int->id,
                    'applicant_name' => $int->application?->applicant?->name ?? 'Applicant',
                    'job_title' => $int->application?->jobPosting?->title ?? 'Honda Position',
                    'scheduled_at' => optional($int->scheduled_at)->format('M d, Y • g:i A') ?? '',
                    'mode' => ucfirst($int->mode ?? 'online'),
                    'interviewer' => $int->interviewer?->name ?? 'Honda Hiring Panel',
                    'location_or_link' => $int->location_or_link ?? 'TBD',
                    'status' => ucfirst($int->status ?? 'scheduled'),
                    'scorecard' => $int->evaluation_feedback ?: ($int->evaluation_score ? "{$int->evaluation_score}/100" : 'Pending Panel Review'),
                ])
                ->all();
        }

        if (! $request->session()->has('demo_interviews')) {
            $request->session()->put('demo_interviews', [
                [
                    'id' => 'int_1',
                    'applicant_name' => 'Kenji Takahashi',
                    'job_title' => 'Connected Vehicle Systems Engineer',
                    'scheduled_at' => 'Dec 04, 2026 • 10:00 AM',
                    'mode' => 'Online',
                    'interviewer' => 'Honda Hiring Manager',
                    'location_or_link' => 'meet.google.com/hnd-telematics-01',
                    'status' => 'Scheduled',
                    'scorecard' => 'Pending Panel Review',
                ],
                [
                    'id' => 'int_2',
                    'applicant_name' => 'Elena Santos',
                    'job_title' => 'Senior Full-Stack Laravel Developer',
                    'scheduled_at' => 'Dec 05, 2026 • 2:00 PM',
                    'mode' => 'Onsite',
                    'interviewer' => 'HR Recruiter & IT Lead',
                    'location_or_link' => 'Honda Philippines HQ, Room 3B',
                    'status' => 'Completed',
                    'scorecard' => '4.6 / 5.0 (Recommended)',
                ],
            ]);
        }

        return $request->session()->get('demo_interviews', []);
    }

    private function getAllApplicants(Request $request): array
    {
        if (PortalSession::databaseReady()) {
            return Application::with(['applicant', 'jobPosting', 'matchResult'])
                ->latest('applied_at')
                ->get()
                ->map(fn (Application $app) => [
                    'id' => (string) $app->id,
                    'full_name' => $app->applicant?->name ?? 'Applicant',
                    'email' => $app->applicant?->email ?? '',
                    'headline' => 'Candidate',
                    'job_title' => $app->jobPosting?->title ?? 'Honda Position',
                    'overall_score' => (int) round($app->matchResult?->overall_score ?? 80),
                    'stage' => ucfirst($app->current_stage),
                    'submitted_at' => optional($app->applied_at)->format('M d, Y') ?? '',
                ])
                ->all();
        }

        $sessionApps = $request->session()->get('demo_applications', []);
        if (! empty($sessionApps)) {
            return $sessionApps;
        }

        return [
            [
                'id' => 'sample_1',
                'full_name' => 'Kenji Takahashi',
                'email' => 'kenji.takahashi@example.com',
                'headline' => 'Connected Vehicle & Backend Engineer',
                'job_title' => 'Connected Vehicle Systems Engineer',
                'overall_score' => 92,
                'stage' => 'Shortlisted',
                'submitted_at' => 'Nov 28, 2026',
            ],
            [
                'id' => 'sample_2',
                'full_name' => 'Elena Santos',
                'email' => 'elena.santos@example.com',
                'headline' => 'Laravel & MySQL Full-Stack Developer',
                'job_title' => 'Senior Full-Stack Laravel Developer',
                'overall_score' => 89,
                'stage' => 'Interview',
                'submitted_at' => 'Nov 29, 2026',
            ],
            [
                'id' => 'sample_3',
                'full_name' => 'Marco Reyes',
                'email' => 'marco.reyes@example.com',
                'headline' => 'Junior Python & Data Analyst',
                'job_title' => 'AI & NLP Recruitment Data Analyst',
                'overall_score' => 84,
                'stage' => 'Screening',
                'submitted_at' => 'Nov 30, 2026',
            ],
            [
                'id' => 'sample_4',
                'full_name' => 'Carla Mendoza',
                'email' => 'carla.mendoza@example.com',
                'headline' => 'IT Support & QA Associate',
                'job_title' => 'Senior Full-Stack Laravel Developer',
                'overall_score' => 68,
                'stage' => 'Submitted',
                'submitted_at' => 'Dec 01, 2026',
            ],
        ];
    }

    private function getToggles(Request $request): array
    {
        if (! $request->session()->has('demo_toggles')) {
            $request->session()->put('demo_toggles', [
                'simulated_matching' => [
                    'label' => 'Simulated Semantic Skill Scoring',
                    'desc' => 'Uses transparent weighted overlap scoring for UI/UX frontend demonstration.',
                    'enabled' => true,
                    'functional' => true,
                    'group' => 'ai',
                ],
                'privacy_consent_banner' => [
                    'label' => 'RA 10173 Data Privacy Consent Prompt',
                    'desc' => 'Enforces consent checkbox display across applicant registration and forms.',
                    'enabled' => true,
                    'functional' => true,
                    'group' => 'compliance',
                ],
                'explainable_badges' => [
                    'label' => 'Show Explainable Skill Match Tags',
                    'desc' => 'Displays matched and missing skill tags in the HR review screen.',
                    'enabled' => true,
                    'functional' => true,
                    'group' => 'ai',
                ],
                'ui_stage_notifications' => [
                    'label' => 'In-App Stage Change Toast Preview',
                    'desc' => 'Shows simulated toast notifications when HR moves candidate stages.',
                    'enabled' => true,
                    'functional' => true,
                    'group' => 'workflow',
                ],
                // Intentionally Non-Functioning / Unfinished Toggles (Backend Phase / Out of Scope)
                'sbert_python_bridge' => [
                    'label' => 'Live Python 3.10 SBERT Microservice Bridge',
                    'desc' => 'Requires backend Python API deployment (planned in next development phase).',
                    'enabled' => false,
                    'functional' => false,
                    'group' => 'ai',
                ],
                'smtp_sms_blaster' => [
                    'label' => 'Automated Live Email & SMS Candidate Blaster',
                    'desc' => 'External mail/SMS gateway not connected during frontend UI/UX stage.',
                    'enabled' => false,
                    'functional' => false,
                    'group' => 'workflow',
                ],
                'external_jobstreet_sync' => [
                    'label' => 'Auto-Publish to External Job Boards API',
                    'desc' => 'Third-party job board integration is locked in UI prototype.',
                    'enabled' => false,
                    'functional' => false,
                    'group' => 'jobs',
                ],
                'biometric_video_ai' => [
                    'label' => 'Facial / Voice Biometric Interview Scoring',
                    'desc' => 'Excluded per approved capstone scope & limitations (Non-Functional).',
                    'enabled' => false,
                    'functional' => false,
                    'group' => 'compliance',
                ],
            ]);
        }

        return $request->session()->get('demo_toggles', []);
    }
}
