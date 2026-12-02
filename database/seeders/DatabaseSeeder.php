<?php

namespace Database\Seeders;

use App\Models\AiMatchResult;
use App\Models\Application;
use App\Models\ApplicationStageHistory;
use App\Models\CandidateProfile;
use App\Models\Interview;
use App\Models\JobPosting;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed Honda HireAI accounts, job postings, sample applications, AI match scores, and interviews.
     */
    public function run(): void
    {
        $password = Hash::make('honda123');

        $admin = User::updateOrCreate(
            ['email' => 'admin@honda-ats.test'],
            [
                'name' => 'System Administrator',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'privacy_consent_at' => now(),
                'password' => $password,
            ]
        );

        $hr = User::updateOrCreate(
            ['email' => 'hr@honda-ats.test'],
            [
                'name' => 'Honda HR Recruiter',
                'role' => User::ROLE_HR_RECRUITER,
                'is_active' => true,
                'privacy_consent_at' => now(),
                'password' => $password,
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => 'manager@honda-ats.test'],
            [
                'name' => 'Honda Hiring Manager',
                'role' => User::ROLE_HIRING_MANAGER,
                'is_active' => true,
                'privacy_consent_at' => now(),
                'password' => $password,
            ]
        );

        User::updateOrCreate(
            ['email' => 'applicant@honda-ats.test'],
            [
                'name' => 'Maria Clara Santos',
                'role' => User::ROLE_APPLICANT,
                'is_active' => true,
                'privacy_consent_at' => now(),
                'password' => $password,
            ]
        );

        // Seed Published & Draft Honda Job Postings
        $jobTelematics = JobPosting::updateOrCreate(
            ['title' => 'Automotive Systems & Telematics Engineer'],
            [
                'created_by' => $hr->id,
                'department' => 'Connected Mobility & IT',
                'employment_type' => 'Full-Time',
                'location' => 'Sta. Rosa, Laguna / Davao',
                'description' => 'Design and scale connected-vehicle APIs, dealership diagnostics portals, and telemetry pipelines for Honda Philippines.',
                'required_skills' => ['Laravel', 'PHP', 'Python', 'MySQL', 'REST APIs', 'Redis', 'Docker', 'IoT'],
                'preferred_skills' => ['CAN-Bus', 'AWS'],
                'min_experience_years' => 3,
                'education_requirement' => 'BS Information Technology / Computer Engineering',
                'status' => JobPosting::STATUS_PUBLISHED,
                'published_at' => now()->subDays(12),
            ]
        );

        $jobDiagnostics = JobPosting::updateOrCreate(
            ['title' => 'Dealership Service & Diagnostics Specialist'],
            [
                'created_by' => $hr->id,
                'department' => 'After-Sales & Service Operations',
                'employment_type' => 'Full-Time',
                'location' => 'Davao City Dealership Hub',
                'description' => 'Lead electronic vehicle diagnostics, Honda Service Information System reporting, and warranty quality checks.',
                'required_skills' => ['Diagnostics', 'OBD-II', 'Automotive Electronics', 'Quality Inspection', 'Reporting'],
                'preferred_skills' => ['Honda SIS', 'ISO 9001'],
                'min_experience_years' => 2,
                'education_requirement' => 'Diploma / BS Automotive or Mechanical Technology',
                'status' => JobPosting::STATUS_PUBLISHED,
                'published_at' => now()->subDays(8),
            ]
        );

        $jobWeb = JobPosting::updateOrCreate(
            ['title' => 'Web Systems Developer (Honda Connect Portal)'],
            [
                'created_by' => $admin->id,
                'department' => 'Digital Transformation',
                'employment_type' => 'Full-Time',
                'location' => 'Hybrid — Davao / Manila',
                'description' => 'Build and maintain dealer scheduling, customer appointment workflows, and internal analytics dashboards.',
                'required_skills' => ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'JavaScript', 'Git'],
                'preferred_skills' => ['AlpineJS', 'Docker'],
                'min_experience_years' => 2,
                'education_requirement' => 'Diploma in IT / BS Computer Science',
                'status' => JobPosting::STATUS_PUBLISHED,
                'published_at' => now()->subDays(5),
            ]
        );

        JobPosting::updateOrCreate(
            ['title' => 'Automotive Quality Assurance Specialist'],
            [
                'created_by' => $hr->id,
                'department' => 'Manufacturing Operations',
                'employment_type' => 'Contract',
                'location' => 'Santa Rosa Plant, Laguna',
                'description' => 'Support assembly compliance checks and root-cause quality documentation.',
                'required_skills' => ['ISO 9001', 'Quality Audit', 'Root Cause Analysis', 'Excel'],
                'preferred_skills' => ['Six Sigma'],
                'min_experience_years' => 1,
                'education_requirement' => 'BS Industrial Engineering',
                'status' => JobPosting::STATUS_DRAFT,
                'published_at' => null,
            ]
        );

        // Seed Sample Candidates + Applications + AI Match Results + Interviews
        $samples = [
            [
                'name' => 'Alnor Cosingan',
                'email' => 'alnor.cosingan@mail.com',
                'phone' => '+63 917 555 0148',
                'location' => 'Davao City, Philippines',
                'headline' => 'Sr. Backend & Telematics Eng.',
                'years_experience' => 5,
                'education' => 'Diploma in Information Technology',
                'skills' => ['Laravel', 'PHP', 'Python', 'MySQL', 'REST APIs', 'Redis', 'Docker', 'IoT'],
                'job' => $jobTelematics,
                'stage' => Application::STAGE_SHORTLISTED,
                'resume_file' => 'Alnor_Cosingan_Resume.pdf',
                'overall' => 92,
                'skills_score' => 96,
                'exp_score' => 90,
                'edu_score' => 88,
                'matched' => ['Laravel', 'PHP', 'Python', 'MySQL', 'REST APIs', 'Docker'],
                'missing' => ['CAN-Bus'],
                'summary_note' => 'Strong overlap in Laravel, Python, MySQL, and API architecture. Proven experience with telemetry ingestion.',
            ],
            [
                'name' => 'Elena Santos',
                'email' => 'elena.santos@example.com',
                'phone' => '+63 918 552 1034',
                'location' => 'Davao City, Philippines',
                'headline' => 'Laravel & MySQL Full-Stack Developer',
                'years_experience' => 3,
                'education' => 'BS Information Technology',
                'skills' => ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'Git'],
                'job' => $jobWeb,
                'stage' => Application::STAGE_INTERVIEW,
                'resume_file' => 'Elena_Santos_CV.pdf',
                'overall' => 89,
                'skills_score' => 91,
                'exp_score' => 86,
                'edu_score' => 88,
                'matched' => ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'Git'],
                'missing' => ['JavaScript'],
                'summary_note' => 'Direct alignment with Honda Connect Portal stack including Laravel, MySQL, and Tailwind CSS.',
            ],
            [
                'name' => 'Kenji Takahashi',
                'email' => 'kenji.takahashi@example.com',
                'phone' => '+63 920 331 9902',
                'location' => 'Santa Rosa, Laguna',
                'headline' => 'Automotive Electronics Technician',
                'years_experience' => 2,
                'education' => 'BS Automotive Technology',
                'skills' => ['Diagnostics', 'OBD-II', 'Automotive Electronics', 'Reporting'],
                'job' => $jobDiagnostics,
                'stage' => Application::STAGE_SCREENING,
                'resume_file' => 'Kenji_Takahashi_Resume.pdf',
                'overall' => 84,
                'skills_score' => 85,
                'exp_score' => 82,
                'edu_score' => 86,
                'matched' => ['Diagnostics', 'OBD-II', 'Automotive Electronics', 'Reporting'],
                'missing' => ['Quality Inspection'],
                'summary_note' => 'Hands-on automotive diagnostics and OBD-II troubleshooting experience.',
            ],
        ];

        foreach ($samples as $idx => $s) {
            $applicantUser = User::updateOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'role' => User::ROLE_APPLICANT,
                    'is_active' => true,
                    'privacy_consent_at' => now(),
                    'password' => $password,
                ]
            );

            CandidateProfile::updateOrCreate(
                ['user_id' => $applicantUser->id],
                [
                    'phone' => $s['phone'],
                    'location' => $s['location'],
                    'headline' => $s['headline'],
                    'years_experience' => $s['years_experience'],
                    'highest_education' => $s['education'],
                    'skills' => $s['skills'],
                    'summary' => $s['summary_note'],
                ]
            );

            $resume = Resume::firstOrCreate(
                [
                    'user_id' => $applicantUser->id,
                    'original_filename' => $s['resume_file'],
                ],
                [
                    'file_path' => 'resumes/' . $s['resume_file'],
                    'mime_type' => 'application/pdf',
                    'file_size' => 184320,
                    'parsed_skills' => $s['skills'],
                    'parse_status' => Resume::PARSE_PARSED,
                ]
            );

            $application = Application::updateOrCreate(
                [
                    'job_posting_id' => $s['job']->id,
                    'applicant_id' => $applicantUser->id,
                ],
                [
                    'resume_id' => $resume->id,
                    'current_stage' => $s['stage'],
                    'human_decision_by' => $hr->id,
                    'human_decision_note' => 'Seeded sample record for Honda ATS review.',
                    'applied_at' => now()->subDays(3 - $idx),
                ]
            );

            AiMatchResult::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'overall_score' => $s['overall'],
                    'skills_score' => $s['skills_score'],
                    'experience_score' => $s['exp_score'],
                    'education_score' => $s['edu_score'],
                    'matched_skills' => $s['matched'],
                    'missing_skills' => $s['missing'],
                    'explanation_summary' => $s['summary_note'],
                    'scoring_mode' => AiMatchResult::MODE_SIMULATED,
                    'screened_at' => now()->subDays(3 - $idx),
                ]
            );

            if (! ApplicationStageHistory::where('application_id', $application->id)->exists()) {
                ApplicationStageHistory::create([
                    'application_id' => $application->id,
                    'from_stage' => null,
                    'to_stage' => $s['stage'],
                    'changed_by' => $hr->id,
                    'remarks' => 'Initial seeded application stage.',
                ]);
            }

            if ($idx < 2 && ! Interview::where('application_id', $application->id)->exists()) {
                Interview::create([
                    'application_id' => $application->id,
                    'interviewer_id' => $manager->id,
                    'scheduled_at' => now()->addDays(2 + $idx)->setTime(10 + ($idx * 4), 0),
                    'mode' => $idx === 0 ? 'online' : 'onsite',
                    'location_or_link' => $idx === 0 ? 'meet.google.com/hnd-telematics-01' : 'Honda Philippines HQ, Room 3B',
                    'status' => $idx === 0 ? Interview::STATUS_SCHEDULED : Interview::STATUS_COMPLETED,
                    'evaluation_score' => $idx === 1 ? 92 : null,
                    'evaluation_feedback' => $idx === 1 ? '4.6 / 5.0 (Recommended)' : null,
                ]);
            }
        }
    }
}
