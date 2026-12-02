<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Honda HireAI — Recruitment &amp; Applicant Tracking Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#0C0D10] text-white flex flex-col justify-between">
    <!-- Top Header -->
    <header class="border-b border-[#23262F] px-6 py-4 flex items-center justify-between max-w-6xl w-full mx-auto">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#CC0000] flex items-center justify-center shadow-lg shadow-red-900/40">
                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 4v16M19 4v16M5 12h14"/>
                </svg>
            </div>
            <div>
                <span class="font-bold text-base tracking-tight">Honda <span class="text-[#EF4444]">HireAI</span></span>
                <p class="text-[11px] text-gray-400">AI-Assisted Recruitment &amp; ATS</p>
            </div>
        </div>

        <div class="flex items-center gap-3 text-xs">
            <span class="px-2.5 py-1 rounded-full bg-[#16181E] border border-[#23262F] text-gray-300">
                {{ $dbReady ? 'MySQL Connected' : 'UI Demo Session Mode' }}
            </span>
            @if($currentUser)
                <form method="POST" action="{{ route('portal.logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#16181E] hover:bg-[#23262F] text-gray-200 font-semibold border border-[#2D313D]">
                        Sign Out ({{ $currentUser['name'] }})
                    </button>
                </form>
            @endif
        </div>
    </header>

    <!-- Main Role Selection -->
    <main class="max-w-5xl w-full mx-auto px-6 py-12">
        @if(session('auth_notice'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-[#16181E] border border-[#CC0000]/50 text-xs text-gray-200">
                {{ session('auth_notice') }}
            </div>
        @endif

        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-[#CC0000]/15 text-[#EF4444] border border-[#CC0000]/30 mb-4">
                <span class="w-2 h-2 rounded-full bg-[#CC0000]"></span>
                Honda Careers &amp; Talent Acquisition
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                Choose Your Portal to Continue
            </h1>
            <p class="text-sm text-gray-400 mt-3 leading-relaxed">
                Applicants must create an account before submitting their application and resume. HR Recruiters &amp; Hiring Managers log in separately to inspect submissions and AI match breakdowns.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Applicant Portal Card -->
            <div class="rounded-2xl bg-[#14161C] border border-[#23262F] hover:border-[#CC0000]/70 transition-all p-7 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-[#CC0000] text-white flex items-center justify-center mb-5 shadow-lg shadow-red-950/50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#EF4444]">Job Applicants</span>
                    <h2 class="text-xl font-bold text-white mt-1">Applicant Portal</h2>
                    <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                        Register a candidate account first, then enter your personal details, qualifications, and resume (PDF/DOCX) to apply for Honda openings.
                    </p>
                </div>

                <div class="mt-7 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('applicant.register') }}"
                       class="flex-1 text-center px-4 py-2.5 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold transition-colors">
                        Create Applicant Account
                    </a>
                    <a href="{{ route('applicant.login') }}"
                       class="flex-1 text-center px-4 py-2.5 rounded-lg border border-[#2D313D] hover:border-white text-gray-200 text-xs font-semibold transition-colors">
                        Applicant Sign In
                    </a>
                </div>
            </div>

            <!-- HR Portal Card -->
            <div class="rounded-2xl bg-[#14161C] border border-[#23262F] hover:border-[#CC0000]/70 transition-all p-7 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-[#0C0D10] border border-[#CC0000]/50 text-[#EF4444] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-gray-400">Authorized Personnel</span>
                    <h2 class="text-xl font-bold text-white mt-1">HR &amp; Hiring Manager Portal</h2>
                    <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                        Sign in as an HR Recruiter or Hiring Manager to inspect submitted applicant profiles, resumes, AI semantic match scores, and update hiring stages.
                    </p>
                </div>

                <div class="mt-7">
                    <a href="{{ route('hr.login') }}"
                       class="block w-full text-center px-4 py-2.5 rounded-lg bg-white hover:bg-gray-100 text-[#0C0D10] text-xs font-bold transition-colors">
                        HR Portal Sign In &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Capstone Presentation Guidelines Quick Reference (Scope, Roles, Demo Accounts, Workflow) -->
        <section class="mt-10 rounded-2xl bg-[#14161C] border border-[#23262F] p-6 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-[#23262F] pb-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#EF4444]">Capstone UI/UX Frontend Presentation</span>
                    <h2 class="text-lg font-bold text-white mt-0.5">AI-Assisted Recruitment &amp; Applicant Tracking System (Honda Philippines)</h2>
                    <p class="text-xs text-gray-400 mt-1">
                        Streamlines resume screening and semantic job-candidate matching while enforcing human-in-the-loop review and RA 10173 data privacy compliance.
                    </p>
                </div>
                <a href="{{ route('jobs.public') }}"
                   class="px-4 py-2 rounded-lg border border-[#2D313D] hover:border-[#CC0000] text-xs font-semibold text-white shrink-0 text-center">
                    Browse Open Jobs &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                <div>
                    <h3 class="font-bold text-white mb-2.5">Demo Login Accounts (All Roles)</h3>
                    <div class="overflow-x-auto rounded-xl border border-[#23262F]">
                        <table class="w-full text-left text-[11px]">
                            <thead class="bg-[#0C0D10] text-gray-400 uppercase">
                                <tr>
                                    <th class="py-2 px-3">Role</th>
                                    <th class="py-2 px-3">Email</th>
                                    <th class="py-2 px-3">Password</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#23262F] text-gray-300">
                                <tr><td class="py-2 px-3 font-semibold text-white">System Admin</td><td class="py-2 px-3 text-[#EF4444]">admin@honda-ats.test</td><td class="py-2 px-3">honda123</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-white">HR Recruiter</td><td class="py-2 px-3 text-[#EF4444]">hr@honda-ats.test</td><td class="py-2 px-3">honda123</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-white">Hiring Manager</td><td class="py-2 px-3 text-[#EF4444]">manager@honda-ats.test</td><td class="py-2 px-3">honda123</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-white">Applicant</td><td class="py-2 px-3 text-[#EF4444]">applicant@honda-ats.test</td><td class="py-2 px-3">honda123</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-white mb-2.5">Approved System Modules Included</h3>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-gray-300">
                        <li class="p-2.5 rounded-lg bg-[#0C0D10] border border-[#23262F]">1. User Accounts &amp; Role Portals</li>
                        <li class="p-2.5 rounded-lg bg-[#0C0D10] border border-[#23262F]">2. Job Postings CRUD &amp; Open Board</li>
                        <li class="p-2.5 rounded-lg bg-[#0C0D10] border border-[#23262F]">3. Resume Upload &amp; Screening</li>
                        <li class="p-2.5 rounded-lg bg-[#0C0D10] border border-[#23262F]">4. Semantic Candidate-Job Matching</li>
                        <li class="p-2.5 rounded-lg bg-[#0C0D10] border border-[#23262F]">5. ATS Pipeline &amp; Interviews</li>
                        <li class="p-2.5 rounded-lg bg-[#0C0D10] border border-[#23262F]">6. Reports &amp; Prototype Toggles</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-[#23262F] py-4 px-6 text-center text-[11px] text-gray-500">
        Honda AI-Assisted Recruitment &amp; Applicant Tracking System &bull; RA 10173 Data Privacy Compliant
    </footer>
</body>
</html>
