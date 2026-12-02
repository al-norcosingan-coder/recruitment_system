(() => {
    const STORAGE_KEY = 'honda_hireai_capstone_ui_v1';

    const DEMO_ACCOUNTS = {
        admin: { id: 'u_admin', name: 'System Administrator', email: 'admin@honda-ats.test', role: 'admin', label: 'System Admin' },
        hr: { id: 'u_hr', name: 'Honda HR Recruiter', email: 'hr@honda-ats.test', role: 'hr_recruiter', label: 'HR Recruiter' },
        manager: { id: 'u_mgr', name: 'Honda Hiring Manager', email: 'manager@honda-ats.test', role: 'hiring_manager', label: 'Hiring Manager' },
        applicant: { id: 'u_app', name: 'Maria Clara Santos', email: 'applicant@honda-ats.test', role: 'applicant', label: 'Applicant' },
    };

    const INITIAL_STATE = {
        currentUser: null,
        route: 'landing', // landing | auth-hr | auth-app-login | auth-app-register | public-jobs | apply | hr-dashboard | hr-applicants | hr-match | hr-jobs | hr-interviews | hr-reports | hr-settings
        selectedApplicantId: 'app_1',
        editingJobId: null,
        showAddJob: false,
        showAddInterview: false,
        filters: { applicantSearch: '', applicantStage: '', jobSearch: '', jobStatus: '', publicJobSearch: '' },
        registeredApplicants: [
            { name: 'Maria Clara Santos', email: 'applicant@honda-ats.test', password: 'honda123' }
        ],
        jobs: [
            {
                id: 'job_1',
                title: 'Connected Vehicle Systems Engineer',
                department: 'Engineering & Telematics',
                location: 'Santa Rosa, Laguna (Hybrid)',
                employment_type: 'Full-Time',
                min_experience: 3,
                skills: 'Python, FastAPI, Docker, AWS, CAN-Bus, REST APIs',
                status: 'Published',
                posted_at: 'Nov 24, 2026',
                summary: 'Design and integrate vehicle telemetry pipelines, diagnostic APIs, and cloud analytics for Honda connected mobility platforms.'
            },
            {
                id: 'job_2',
                title: 'Senior Full-Stack Laravel Developer',
                department: 'Enterprise IT & Dealer Systems',
                location: 'Davao City / Makati (Hybrid)',
                employment_type: 'Full-Time',
                min_experience: 2,
                skills: 'PHP, Laravel, MySQL, Tailwind CSS, REST APIs, Git',
                status: 'Published',
                posted_at: 'Nov 26, 2026',
                summary: 'Develop internal dealership portals, recruitment tools, and digital service workflows across Honda Philippines.'
            },
            {
                id: 'job_3',
                title: 'AI & NLP Recruitment Data Analyst',
                department: 'People Analytics & HR Tech',
                location: 'BGC, Taguig City',
                employment_type: 'Full-Time',
                min_experience: 2,
                skills: 'Python, Sentence-BERT, Scikit-learn, SQL, PowerBI',
                status: 'Published',
                posted_at: 'Nov 28, 2026',
                summary: 'Evaluate semantic similarity models and track hiring funnel efficiency while preserving explainable human-in-the-loop review.'
            },
            {
                id: 'job_4',
                title: 'Automotive Quality Assurance Specialist',
                department: 'Manufacturing Operations',
                location: 'Santa Rosa Plant, Laguna',
                employment_type: 'Contract',
                min_experience: 1,
                skills: 'ISO 9001, Quality Audit, Root Cause Analysis, Excel',
                status: 'Draft',
                posted_at: 'Nov 30, 2026',
                summary: 'Support assembly compliance checks and root-cause quality documentation.'
            }
        ],
        applicants: [
            {
                id: 'app_1',
                full_name: 'Kenji Takahashi',
                email: 'kenji.takahashi@example.com',
                phone: '+63 917 441 8820',
                location: 'Santa Rosa, Laguna',
                headline: 'Connected Vehicle & Backend Engineer',
                years_experience: 4,
                highest_education: 'BS Computer Engineering',
                job_title: 'Connected Vehicle Systems Engineer',
                skills: ['Python', 'FastAPI', 'Docker', 'AWS', 'REST APIs'],
                missing_skills: ['CAN-Bus'],
                resume_name: 'Kenji_Takahashi_Resume.pdf',
                overall_score: 92,
                skills_score: 94,
                exp_score: 90,
                edu_score: 91,
                stage: 'Shortlisted',
                submitted_at: 'Nov 28, 2026'
            },
            {
                id: 'app_2',
                full_name: 'Elena Santos',
                email: 'elena.santos@example.com',
                phone: '+63 918 552 1034',
                location: 'Davao City, Philippines',
                headline: 'Laravel & MySQL Full-Stack Developer',
                years_experience: 3,
                highest_education: 'Diploma in Information Technology',
                job_title: 'Senior Full-Stack Laravel Developer',
                skills: ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'Git'],
                missing_skills: ['REST APIs'],
                resume_name: 'Elena_Santos_CV.pdf',
                overall_score: 89,
                skills_score: 91,
                exp_score: 86,
                edu_score: 88,
                stage: 'Interview',
                submitted_at: 'Nov 29, 2026'
            },
            {
                id: 'app_3',
                full_name: 'Marco Reyes',
                email: 'marco.reyes@example.com',
                phone: '+63 920 331 9902',
                location: 'Makati City, Philippines',
                headline: 'Junior Python & Data Analyst',
                years_experience: 2,
                highest_education: 'BS Information Technology',
                job_title: 'AI & NLP Recruitment Data Analyst',
                skills: ['Python', 'SQL', 'Scikit-learn'],
                missing_skills: ['Sentence-BERT', 'PowerBI'],
                resume_name: 'Marco_Reyes_Resume.docx',
                overall_score: 84,
                skills_score: 80,
                exp_score: 85,
                edu_score: 89,
                stage: 'Screening',
                submitted_at: 'Nov 30, 2026'
            },
            {
                id: 'app_4',
                full_name: 'Carla Mendoza',
                email: 'carla.mendoza@example.com',
                phone: '+63 927 812 3409',
                location: 'Quezon City, Philippines',
                headline: 'IT Support & QA Associate',
                years_experience: 1,
                highest_education: 'BS Computer Science',
                job_title: 'Senior Full-Stack Laravel Developer',
                skills: ['PHP', 'Git'],
                missing_skills: ['Laravel', 'MySQL', 'Tailwind CSS', 'REST APIs'],
                resume_name: 'Carla_Mendoza_Resume.pdf',
                overall_score: 68,
                skills_score: 62,
                exp_score: 70,
                edu_score: 80,
                stage: 'Submitted',
                submitted_at: 'Dec 01, 2026'
            }
        ],
        interviews: [
            {
                id: 'int_1',
                applicant_name: 'Kenji Takahashi',
                job_title: 'Connected Vehicle Systems Engineer',
                scheduled_at: 'Dec 04, 2026 • 10:00 AM',
                mode: 'Online',
                interviewer: 'Honda Hiring Manager',
                location_or_link: 'meet.google.com/hnd-telematics-01',
                status: 'Scheduled',
                scorecard: 'Pending Panel Review'
            },
            {
                id: 'int_2',
                applicant_name: 'Elena Santos',
                job_title: 'Senior Full-Stack Laravel Developer',
                scheduled_at: 'Dec 05, 2026 • 2:00 PM',
                mode: 'Onsite',
                interviewer: 'HR Recruiter & IT Lead',
                location_or_link: 'Honda Philippines HQ, Room 3B',
                status: 'Completed',
                scorecard: '4.6 / 5.0 (Recommended)'
            }
        ],
        toggles: {
            simulated_matching: { label: 'Simulated Semantic Skill Scoring', desc: 'Transparent weighted skill similarity for frontend UI/UX demo.', enabled: true, functional: true },
            privacy_consent_banner: { label: 'RA 10173 Data Privacy Consent Prompt', desc: 'Displays required Data Privacy Act checkbox across forms.', enabled: true, functional: true },
            explainable_badges: { label: 'Show Explainable Skill Match Tags', desc: 'Highlights matched vs missing skills on candidate review.', enabled: true, functional: true },
            ui_stage_notifications: { label: 'In-App Stage Change Toast Preview', desc: 'Triggers simulated confirmation feedback on stage changes.', enabled: true, functional: true },
            // Intentionally Non-Functioning Toggles (per presentation rules & user request)
            sbert_python_bridge: { label: 'Live Python 3.10 SBERT Microservice Bridge', desc: 'Planned backend Python service (non-functional in frontend stage).', enabled: false, functional: false },
            smtp_sms_blaster: { label: 'Automated Live Email & SMS Candidate Blaster', desc: 'External mail/SMS gateway not connected in frontend demo.', enabled: false, functional: false },
            external_jobstreet_sync: { label: 'Auto-Publish to External Job Boards API', desc: 'Third-party board integration locked in UI prototype.', enabled: false, functional: false },
            biometric_video_ai: { label: 'Facial / Voice Biometric Interview Scoring', desc: 'Excluded per Capstone Scope & Limitations (non-functional).', enabled: false, functional: false }
        }
    };

    function loadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) return structuredClone(INITIAL_STATE);
            return { ...structuredClone(INITIAL_STATE), ...JSON.parse(raw) };
        } catch {
            return structuredClone(INITIAL_STATE);
        }
    }

    let state = loadState();
    function save() {
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch {}
    }

    let toastTimer;
    window.showToast = function (msg) {
        const el = document.getElementById('toast');
        document.getElementById('toast-msg').textContent = msg;
        el.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.add('hidden'), 3200);
    };

    function isHrRole(role) {
        return ['admin', 'hr_recruiter', 'hiring_manager'].includes(role);
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    window.navTo = function (route, extraId = null) {
        if (extraId) state.selectedApplicantId = extraId;
        // Role guard
        if (route.startsWith('hr-') && !isHrRole(state.currentUser?.role)) {
            showToast('Please sign in with an HR, Hiring Manager, or Admin account.');
            route = 'auth-hr';
        }
        if (route === 'apply' && state.currentUser?.role !== 'applicant') {
            showToast('Please create or sign in to an Applicant account before applying.');
            route = 'auth-app-login';
        }
        state.route = route;
        save();
        render();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    window.quickLogin = function (key) {
        const acct = DEMO_ACCOUNTS[key];
        state.currentUser = { ...acct };
        state.route = isHrRole(acct.role) ? 'hr-dashboard' : 'apply';
        save();
        render();
        showToast(`Signed in as ${acct.name} (${acct.label}) — UI Demo.`);
    };

    window.signOut = function () {
        state.currentUser = null;
        state.route = 'landing';
        save();
        render();
        showToast('Signed out cleanly.');
    };

    window.resetPrototypeData = function () {
        localStorage.removeItem(STORAGE_KEY);
        state = structuredClone(INITIAL_STATE);
        render();
        showToast('Demo data reset to defaults.');
    };

    window.handleToggleClick = function (key) {
        const t = state.toggles[key];
        if (!t) return;
        if (!t.functional) {
            // Intentionally non-functional: state does not change!
            return;
        }
        t.enabled = !t.enabled;
        save();
        render();
        showToast(`${t.label} switched ${t.enabled ? 'ON' : 'OFF'} (Simulated UI).`);
    };

    window.toggleSidebarMobile = function () {
        const sb = document.getElementById('mobile-sidebar');
        const bd = document.getElementById('mobile-backdrop');
        if (sb && bd) {
            sb.classList.toggle('-translate-x-full');
            bd.classList.toggle('hidden');
        }
    };

    function renderToggleItem(key, t) {
        const statusBadge = t.functional
            ? `<span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Simulated UI Toggle</span>`
            : `<span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-500 border border-gray-200">Non-Functional (Backend Phase)</span>`;

        const switchHtml = t.functional
            ? `<button type="button" onclick="handleToggleClick('${key}')" aria-pressed="${t.enabled}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors shrink-0 ${t.enabled ? 'bg-[#CC0000]' : 'bg-gray-300'}"><span class="inline-block h-4 w-4 transform rounded-full bg-white shadow transition-transform ${t.enabled ? 'translate-x-6' : 'translate-x-1'}"></span></button>`
            : `<button type="button" onclick="handleToggleClick('${key}')" aria-disabled="true" title="Non-functional in frontend UI prototype" class="relative inline-flex h-6 w-11 items-center rounded-full bg-gray-200 opacity-65 cursor-not-allowed shrink-0"><span class="inline-block h-4 w-4 transform rounded-full bg-white shadow translate-x-1"></span></button>`;

        return `
            <div class="flex items-start justify-between gap-4 py-3 border-b border-gray-100 last:border-b-0">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-xs font-bold text-[#0C0D10]">${escapeHtml(t.label)}</p>
                        ${statusBadge}
                    </div>
                    <p class="text-[11px] text-gray-500 mt-0.5">${escapeHtml(t.desc)}</p>
                </div>
                ${switchHtml}
            </div>
        `;
    }

    function renderShell(innerHtml) {
        const u = state.currentUser;
        const hr = isHrRole(u?.role);
        const navItems = hr ? [
            { id: 'hr-dashboard', label: 'Dashboard' },
            { id: 'hr-applicants', label: 'Applicants Inbox' },
            { id: 'hr-match', label: 'Semantic Match', badge: 'AI' },
            { id: 'hr-jobs', label: 'Job Postings' },
            { id: 'hr-interviews', label: 'Interviews' },
            { id: 'hr-reports', label: 'Reports' },
            { id: 'hr-settings', label: 'System Toggles' },
            { id: 'landing', label: 'Presentation Home' },
        ] : [
            { id: 'apply', label: 'Apply / My Profile' },
            { id: 'public-jobs', label: 'Open Jobs' },
            { id: 'landing', label: 'Presentation Home' },
        ];

        const navHtml = navItems.map(item => {
            const active = state.route === item.id;
            return `
                <button type="button" onclick="navTo('${item.id}')"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-left transition-all ${active ? 'sidebar-link-active text-white font-semibold' : 'text-gray-400 hover:text-white hover:bg-[#16181E]'}">
                    <span>${item.label}</span>
                    ${item.badge ? `<span class="px-2 py-0.5 text-[10px] font-bold rounded-full ${active ? 'bg-black/30 text-white' : 'bg-[#CC0000] text-white'}">${item.badge}</span>` : ''}
                </button>
            `;
        }).join('');

        return `
            <div class="min-h-screen flex bg-[#F4F5F7]">
                <div id="mobile-backdrop" class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden" onclick="toggleSidebarMobile()"></div>
                <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-[#0C0D10] text-gray-300 flex flex-col justify-between border-r border-[#23262F] transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
                    <div>
                        <div class="px-5 py-5 flex items-center justify-between border-b border-[#1D2028]">
                            <button type="button" onclick="navTo('landing')" class="flex items-center gap-3 text-left">
                                <div class="w-9 h-9 rounded-lg bg-[#CC0000] flex items-center justify-center font-extrabold text-white">H</div>
                                <div>
                                    <div class="text-white font-bold text-base">Honda <span class="text-[#EF4444]">HireAI</span></div>
                                    <p class="text-[10px] uppercase tracking-widest text-gray-500">UI/UX Prototype</p>
                                </div>
                            </button>
                            <button type="button" class="lg:hidden text-gray-400" onclick="toggleSidebarMobile()">✕</button>
                        </div>
                        <nav class="px-3 py-4 space-y-1 text-[13px] font-medium">${navHtml}</nav>
                    </div>
                    <div class="p-3.5 border-t border-[#1D2028] space-y-2">
                        ${u ? `
                            <div class="px-2.5 py-2 rounded-lg bg-[#14161C] border border-[#23262F]">
                                <p class="text-xs font-semibold text-white truncate">${escapeHtml(u.name)}</p>
                                <p class="text-[10px] text-[#EF4444] uppercase font-bold">${escapeHtml(u.label || u.role)}</p>
                            </div>
                            <button type="button" onclick="signOut()" class="w-full py-2 px-3 rounded-lg border border-[#2D313D] hover:border-[#CC0000] text-xs font-semibold text-gray-300 hover:text-white">Sign Out</button>
                        ` : `
                            <button type="button" onclick="navTo('landing')" class="w-full py-2 px-3 rounded-lg bg-[#CC0000] text-white text-xs font-bold">Select Role / Sign In</button>
                        `}
                    </div>
                </aside>
                <div class="flex-1 lg:pl-60 flex flex-col min-w-0">
                    <header class="lg:hidden bg-[#0C0D10] text-white px-4 py-3 flex items-center justify-between border-b border-[#23262F]">
                        <div class="flex items-center gap-2"><span class="w-7 h-7 rounded bg-[#CC0000] flex items-center justify-center font-bold text-sm">H</span><span class="font-bold text-sm">Honda <span class="text-[#EF4444]">HireAI</span></span></div>
                        <button type="button" onclick="toggleSidebarMobile()" class="px-2.5 py-1 rounded bg-[#16181E] text-xs font-semibold">Menu</button>
                    </header>
                    <main class="flex-1 p-5 lg:p-6 max-w-[1600px] w-full mx-auto">
                        <div class="mb-4 px-3.5 py-2 rounded-lg bg-[#0C0D10] text-white text-[11px] flex flex-wrap items-center justify-between gap-2">
                            <span><strong>Frontend UI/UX Demo Mode:</strong> Sample data &amp; simulated browser interactions are active (no database required).</span>
                            <button type="button" onclick="resetPrototypeData()" class="underline text-[#EF4444] font-semibold">Reset Sample Data</button>
                        </div>
                        ${innerHtml}
                    </main>
                </div>
            </div>
        `;
    }

    function renderLanding() {
        return `
            <div class="min-h-screen bg-[#0C0D10] text-white flex flex-col justify-between">
                <header class="border-b border-[#23262F] px-6 py-4 flex flex-wrap items-center justify-between gap-3 max-w-6xl w-full mx-auto">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#CC0000] flex items-center justify-center font-extrabold">H</div>
                        <div>
                            <span class="font-bold text-base">Honda <span class="text-[#EF4444]">HireAI</span></span>
                            <p class="text-[11px] text-gray-400">AI-Assisted Recruitment &amp; Applicant Tracking System</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="px-3 py-1 rounded-full bg-[#16181E] border border-[#23262F] text-emerald-400 font-semibold">Hosted UI/UX Frontend Prototype</span>
                        ${state.currentUser ? `<button onclick="signOut()" class="px-3 py-1.5 rounded-lg bg-[#CC0000] font-semibold">Sign Out (${escapeHtml(state.currentUser.name)})</button>` : ''}
                    </div>
                </header>

                <main class="max-w-6xl w-full mx-auto px-6 py-10 space-y-8">
                    <div class="text-center max-w-3xl mx-auto">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-[#CC0000]/15 text-[#EF4444] border border-[#CC0000]/30 mb-3">
                            Holy Child College of Davao • Capstone UI/UX Presentation
                        </span>
                        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                            AI-Assisted Recruitment &amp; Applicant Tracking System
                        </h1>
                        <p class="text-sm text-gray-400 mt-3 leading-relaxed">
                            Designed for Honda Philippines to replace manual resume bottlenecks with explainable semantic matching, role-based portals, interview tracking, and RA 10173 compliance.
                        </p>
                    </div>

                    <!-- Portal Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="rounded-2xl bg-[#14161C] border border-[#23262F] p-7 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-[#EF4444]">Job Applicants</span>
                                <h2 class="text-xl font-bold mt-1">Applicant Portal</h2>
                                <p class="text-xs text-gray-400 mt-2">Browse open Honda roles, create an applicant account, and submit qualifications &amp; resumes.</p>
                            </div>
                            <div class="mt-6 flex flex-wrap gap-2.5">
                                <button onclick="navTo('auth-app-register')" class="flex-1 px-4 py-2.5 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-xs font-bold">Register Account</button>
                                <button onclick="navTo('auth-app-login')" class="flex-1 px-4 py-2.5 rounded-lg border border-[#2D313D] hover:border-white text-xs font-semibold">Applicant Sign In</button>
                                <button onclick="navTo('public-jobs')" class="w-full px-4 py-2 rounded-lg bg-[#0C0D10] border border-[#23262F] text-xs text-gray-300 hover:text-white">Browse Open Jobs Board &rarr;</button>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-[#14161C] border border-[#23262F] p-7 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-gray-400">Authorized Personnel</span>
                                <h2 class="text-xl font-bold mt-1">HR, Hiring Manager &amp; Admin Portal</h2>
                                <p class="text-xs text-gray-400 mt-2">Inspect dashboard metrics, manage job postings, review semantic match scores, schedule interviews, and view reports.</p>
                            </div>
                            <div class="mt-6 space-y-2.5">
                                <button onclick="navTo('auth-hr')" class="w-full px-4 py-2.5 rounded-lg bg-white hover:bg-gray-100 text-[#0C0D10] text-xs font-bold">Open HR / Admin Login &rarr;</button>
                                <div class="grid grid-cols-3 gap-2 text-[11px]">
                                    <button onclick="quickLogin('admin')" class="py-1.5 px-2 rounded bg-[#0C0D10] border border-[#2D313D] hover:border-[#CC0000]">1-Click Admin</button>
                                    <button onclick="quickLogin('hr')" class="py-1.5 px-2 rounded bg-[#0C0D10] border border-[#2D313D] hover:border-[#CC0000]">1-Click HR</button>
                                    <button onclick="quickLogin('manager')" class="py-1.5 px-2 rounded bg-[#0C0D10] border border-[#2D313D] hover:border-[#CC0000]">1-Click Manager</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Required Presentation Details (Demo Accounts + Modules + Workflow) -->
                    <div class="rounded-2xl bg-[#14161C] border border-[#23262F] p-6 grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">
                        <div>
                            <h3 class="font-bold text-white text-sm mb-3">Demo Login Accounts (Click to Launch Role)</h3>
                            <div class="overflow-x-auto rounded-xl border border-[#23262F]">
                                <table class="w-full text-left text-[11px]">
                                    <thead class="bg-[#0C0D10] text-gray-400 uppercase">
                                        <tr><th class="py-2 px-3">Role</th><th class="py-2 px-3">Credentials</th><th class="py-2 px-3 text-right">Quick Demo</th></tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#23262F] text-gray-300">
                                        <tr><td class="py-2 px-3 font-semibold text-white">System Admin</td><td class="py-2 px-3 text-[#EF4444]">admin@honda-ats.test / honda123</td><td class="py-2 px-3 text-right"><button onclick="quickLogin('admin')" class="px-2.5 py-1 rounded bg-[#CC0000] text-white font-semibold">Enter</button></td></tr>
                                        <tr><td class="py-2 px-3 font-semibold text-white">HR Recruiter</td><td class="py-2 px-3 text-[#EF4444]">hr@honda-ats.test / honda123</td><td class="py-2 px-3 text-right"><button onclick="quickLogin('hr')" class="px-2.5 py-1 rounded bg-[#CC0000] text-white font-semibold">Enter</button></td></tr>
                                        <tr><td class="py-2 px-3 font-semibold text-white">Hiring Manager</td><td class="py-2 px-3 text-[#EF4444]">manager@honda-ats.test / honda123</td><td class="py-2 px-3 text-right"><button onclick="quickLogin('manager')" class="px-2.5 py-1 rounded bg-[#CC0000] text-white font-semibold">Enter</button></td></tr>
                                        <tr><td class="py-2 px-3 font-semibold text-white">Applicant</td><td class="py-2 px-3 text-[#EF4444]">applicant@honda-ats.test / honda123</td><td class="py-2 px-3 text-right"><button onclick="quickLogin('applicant')" class="px-2.5 py-1 rounded bg-[#CC0000] text-white font-semibold">Enter</button></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <h3 class="font-bold text-white text-sm">Complete Presentation Flow &amp; Modules</h3>
                            <p class="text-[11px] text-gray-400 leading-relaxed">
                                <strong class="text-white">End-to-End Workflow:</strong> Applicant Registers &rarr; Browses Open Jobs &rarr; Submits Resume &amp; Consent &rarr; HR Signs In &rarr; Inspects Dashboard &amp; AI Match Score &rarr; Shortlists Candidate &rarr; Schedules Interview &rarr; Views Conversion Reports.
                            </p>
                            <div class="grid grid-cols-2 gap-2 text-[11px] text-gray-300">
                                <div class="p-2 rounded bg-[#0C0D10] border border-[#23262F]">✓ Role-Based Login &amp; Register</div>
                                <div class="p-2 rounded bg-[#0C0D10] border border-[#23262F]">✓ Job Postings Add/Edit/Delete</div>
                                <div class="p-2 rounded bg-[#0C0D10] border border-[#23262F]">✓ Semantic Match Breakdown</div>
                                <div class="p-2 rounded bg-[#0C0D10] border border-[#23262F]">✓ Working vs Locked Toggles</div>
                            </div>
                        </div>
                    </div>
                </main>

                <footer class="border-t border-[#23262F] py-4 px-6 text-center text-[11px] text-gray-500">
                    Honda AI-Assisted Recruitment &amp; ATS • Capstone UI/UX Frontend Presentation
                </footer>
            </div>
        `;
    }

    function renderAuth() {
        if (state.route === 'auth-hr') {
            return `
                <div class="min-h-screen bg-[#0C0D10] flex items-center justify-center p-4">
                    <div class="max-w-md w-full bg-[#14161C] rounded-2xl border border-[#23262F] p-6 space-y-4 text-white">
                        <div class="flex items-center justify-between border-b border-[#23262F] pb-3">
                            <span class="font-bold">Honda <span class="text-[#EF4444]">HireAI</span> HR Login</span>
                            <button onclick="navTo('landing')" class="text-xs text-gray-400 hover:text-white">&larr; Home</button>
                        </div>
                        <form onsubmit="submitHrLogin(event)" class="space-y-3 text-xs">
                            <div><label class="block mb-1 text-gray-300">Email</label><input id="hr-email" type="email" value="hr@honda-ats.test" required class="w-full px-3 py-2 rounded-lg bg-[#0C0D10] border border-[#2D313D]"></div>
                            <div><label class="block mb-1 text-gray-300">Password</label><input id="hr-pass" type="password" value="honda123" required class="w-full px-3 py-2 rounded-lg bg-[#0C0D10] border border-[#2D313D]"></div>
                            <div class="grid grid-cols-3 gap-1.5 pt-1">
                                <button type="button" onclick="quickLogin('admin')" class="py-1.5 rounded bg-[#0C0D10] border border-[#2D313D] hover:border-[#CC0000]">Admin</button>
                                <button type="button" onclick="quickLogin('hr')" class="py-1.5 rounded bg-[#0C0D10] border border-[#2D313D] hover:border-[#CC0000]">HR Recruiter</button>
                                <button type="button" onclick="quickLogin('manager')" class="py-1.5 rounded bg-[#0C0D10] border border-[#2D313D] hover:border-[#CC0000]">Manager</button>
                            </div>
                            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#CC0000] font-bold">Sign In to HR Dashboard &rarr;</button>
                        </form>
                    </div>
                </div>
            `;
        }
        if (state.route === 'auth-app-register') {
            return `
                <div class="min-h-screen bg-[#F4F5F7] flex items-center justify-center p-4">
                    <div class="max-w-md w-full bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden">
                        <div class="bg-[#0C0D10] px-6 py-4 text-white flex justify-between items-center border-b-4 border-[#CC0000]">
                            <span class="font-bold text-sm">Applicant Registration</span>
                            <button onclick="navTo('landing')" class="text-xs text-gray-300">&larr; Home</button>
                        </div>
                        <form onsubmit="submitAppRegister(event)" class="p-6 space-y-3 text-xs">
                            <div><label class="block font-semibold mb-1">Full Name *</label><input id="reg-name" required placeholder="Juan Dela Cruz" class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                            <div><label class="block font-semibold mb-1">Email *</label><input id="reg-email" type="email" required placeholder="juan@example.com" class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                            <div><label class="block font-semibold mb-1">Password *</label><input id="reg-pass" type="password" required minlength="6" placeholder="Min 6 characters" class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                            <label class="flex items-start gap-2 p-2.5 rounded bg-[#FEF2F2] border border-[#FECACA]"><input type="checkbox" checked required><span>I agree to the RA 10173 Data Privacy notice.</span></label>
                            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#CC0000] text-white font-bold">Create Applicant Account &rarr;</button>
                            <div class="text-center pt-2"><button type="button" onclick="navTo('auth-app-login')" class="text-[#CC0000] font-semibold">Already have an account? Sign In</button></div>
                        </form>
                    </div>
                </div>
            `;
        }
        return `
            <div class="min-h-screen bg-[#F4F5F7] flex items-center justify-center p-4">
                <div class="max-w-md w-full bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden">
                    <div class="bg-[#0C0D10] px-6 py-4 text-white flex justify-between items-center border-b-4 border-[#CC0000]">
                        <span class="font-bold text-sm">Applicant Sign In</span>
                        <button onclick="navTo('landing')" class="text-xs text-gray-300">&larr; Home</button>
                    </div>
                    <form onsubmit="submitAppLogin(event)" class="p-6 space-y-3 text-xs">
                        <div><label class="block font-semibold mb-1">Email</label><input id="app-login-email" type="email" value="applicant@honda-ats.test" required class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                        <div><label class="block font-semibold mb-1">Password</label><input id="app-login-pass" type="password" value="honda123" required class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                        <button type="submit" class="w-full py-2.5 rounded-lg bg-[#CC0000] text-white font-bold">Sign In &rarr;</button>
                        <button type="button" onclick="quickLogin('applicant')" class="w-full py-2 rounded-lg bg-[#0C0D10] text-white font-semibold">1-Click Demo Applicant Sign In</button>
                        <div class="text-center pt-2"><button type="button" onclick="navTo('auth-app-register')" class="text-[#CC0000] font-semibold">Create New Applicant Account</button></div>
                    </form>
                </div>
            </div>
        `;
    }

    window.submitHrLogin = function (e) {
        e.preventDefault();
        const email = document.getElementById('hr-email').value.trim().toLowerCase();
        const match = Object.values(DEMO_ACCOUNTS).find(a => a.email === email && isHrRole(a.role));
        if (!match) return showToast('Use admin@honda-ats.test, hr@honda-ats.test, or manager@honda-ats.test.');
        state.currentUser = { ...match };
        state.route = 'hr-dashboard';
        save(); render(); showToast(`Signed in as ${match.name}.`);
    };

    window.submitAppRegister = function (e) {
        e.preventDefault();
        const name = document.getElementById('reg-name').value.trim();
        const email = document.getElementById('reg-email').value.trim().toLowerCase();
        const password = document.getElementById('reg-pass').value;
        state.registeredApplicants.push({ name, email, password });
        state.currentUser = { id: 'u_' + Date.now(), name, email, role: 'applicant', label: 'Applicant' };
        state.route = 'apply';
        save(); render(); showToast(`Welcome ${name}! Account created.`);
    };

    window.submitAppLogin = function (e) {
        e.preventDefault();
        const email = document.getElementById('app-login-email').value.trim().toLowerCase();
        const found = state.registeredApplicants.find(a => a.email === email);
        if (!found) return showToast('Account not found in demo session. Try applicant@honda-ats.test or register.');
        state.currentUser = { id: 'u_' + Date.now(), name: found.name, email: found.email, role: 'applicant', label: 'Applicant' };
        state.route = 'apply';
        save(); render(); showToast(`Signed in as ${found.name}.`);
    };

    function renderHrDashboard() {
        const avg = Math.round(state.applicants.reduce((s, a) => s + a.overall_score, 0) / Math.max(1, state.applicants.length));
        const activeJobs = state.jobs.filter(j => j.status === 'Published').length;
        const recent = state.applicants.slice(0, 4).map(a => `
            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold text-[#0C0D10]">${escapeHtml(a.full_name)}</p>
                    <p class="text-[11px] text-gray-500">${escapeHtml(a.job_title)} • ${escapeHtml(a.submitted_at)}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FEF2F2] text-[#CC0000] border border-[#FECACA]">${a.overall_score}% Match</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">${escapeHtml(a.stage)}</span>
                    <button onclick="navTo('hr-match','${a.id}')" class="text-xs font-semibold text-[#CC0000] hover:underline">Inspect</button>
                </div>
            </div>
        `).join('');

        const toggleCards = Object.entries(state.toggles).slice(0, 6).map(([k, t]) => renderToggleItem(k, t)).join('');

        return renderShell(`
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h1 class="text-2xl font-bold text-[#0C0D10]">Recruitment Dashboard</h1>
                    <p class="text-xs text-gray-500">Overview of Honda hiring requisitions, semantic match rankings, and module toggles.</p>
                </div>
                <div class="flex gap-2">
                    <button onclick="navTo('hr-jobs')" class="px-3.5 py-2 rounded-lg border border-gray-300 bg-white text-xs font-semibold">Manage Jobs</button>
                    <button onclick="navTo('hr-applicants')" class="px-4 py-2 rounded-lg bg-[#CC0000] text-white text-xs font-bold">Review Applicants &rarr;</button>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="honda-card p-5 border-t-4 border-t-[#CC0000]"><p class="text-[11px] font-semibold uppercase text-gray-500">Total Applicants</p><p class="text-3xl font-extrabold mt-1">${state.applicants.length}</p></div>
                <div class="honda-card p-5 border-t-4 border-t-[#0C0D10]"><p class="text-[11px] font-semibold uppercase text-gray-500">Active Jobs</p><p class="text-3xl font-extrabold mt-1">${activeJobs}</p></div>
                <div class="honda-card p-5 border-t-4 border-t-[#CC0000]"><p class="text-[11px] font-semibold uppercase text-gray-500">Avg. Match Score</p><p class="text-3xl font-extrabold text-[#CC0000] mt-1">${avg}%</p></div>
                <div class="honda-card p-5 border-t-4 border-t-[#0C0D10]"><p class="text-[11px] font-semibold uppercase text-gray-500">Interviews</p><p class="text-3xl font-extrabold mt-1">${state.interviews.length}</p></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 honda-card p-5">
                    <div class="flex justify-between items-center mb-3"><h2 class="text-sm font-bold">Recent Candidates</h2><button onclick="navTo('hr-applicants')" class="text-xs font-semibold text-[#CC0000]">View All &rarr;</button></div>
                    <div class="divide-y divide-gray-100">${recent}</div>
                </div>
                <div class="lg:col-span-5 honda-card p-5">
                    <div class="flex justify-between items-center mb-2"><h2 class="text-sm font-bold">Feature Toggles (Simulated vs Non-Functional)</h2><button onclick="navTo('hr-settings')" class="text-xs font-semibold text-[#CC0000]">All</button></div>
                    <div>${toggleCards}</div>
                </div>
            </div>
        `);
    }

    function renderHrApplicants() {
        const q = state.filters.applicantSearch.toLowerCase();
        const st = state.filters.applicantStage.toLowerCase();
        const filtered = state.applicants.filter(a => {
            const matchesQ = !q || a.full_name.toLowerCase().includes(q) || a.email.toLowerCase().includes(q) || a.job_title.toLowerCase().includes(q);
            const matchesSt = !st || a.stage.toLowerCase() === st;
            return matchesQ && matchesSt;
        });

        const rows = filtered.map(a => `
            <tr class="hover:bg-[#FEF2F2]/40">
                <td class="py-3.5 px-4"><div class="font-bold text-[#0C0D10]">${escapeHtml(a.full_name)}</div><div class="text-[11px] text-gray-500">${escapeHtml(a.headline)}</div></td>
                <td class="py-3.5 px-4"><div class="font-semibold">${escapeHtml(a.job_title)}</div><div class="text-[11px] text-gray-500">${a.skills.slice(0, 3).join(', ')}</div></td>
                <td class="py-3.5 px-4 text-gray-600">${escapeHtml(a.email)}<div class="text-[11px] text-[#CC0000]">${escapeHtml(a.resume_name || 'No file')}</div></td>
                <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full font-bold bg-[#FEF2F2] text-[#CC0000]">${a.overall_score}%</span></td>
                <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full bg-[#0C0D10] text-white text-[11px]">${escapeHtml(a.stage)}</span></td>
                <td class="py-3.5 px-4 text-right"><button onclick="navTo('hr-match','${a.id}')" class="px-3 py-1.5 rounded-lg bg-[#CC0000] text-white font-semibold">Check Match &rarr;</button></td>
            </tr>
        `).join('');

        return renderShell(`
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div><h1 class="text-2xl font-bold text-[#0C0D10]">Submitted Applicants</h1><p class="text-xs text-gray-500">Search, filter, and inspect candidate profiles &amp; AI semantic match breakdowns.</p></div>
            </div>
            <div class="honda-card p-4 mb-5 flex flex-col sm:flex-row gap-3">
                <input value="${escapeHtml(state.filters.applicantSearch)}" oninput="state.filters.applicantSearch=this.value;render();" placeholder="Search applicant name, email, or role..." class="flex-1 px-3.5 py-2 text-xs rounded-lg border border-gray-300">
                <select onchange="state.filters.applicantStage=this.value;render();" class="sm:w-44 px-3 py-2 text-xs rounded-lg border border-gray-300 bg-white">
                    <option value="">All Stages</option>
                    ${['Submitted', 'Screening', 'Shortlisted', 'Interview', 'Rejected'].map(s => `<option value="${s}" ${state.filters.applicantStage === s ? 'selected' : ''}>${s}</option>`).join('')}
                </select>
            </div>
            <div class="honda-card overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead><tr class="bg-[#0C0D10] text-[11px] uppercase text-gray-300"><th class="py-3 px-4">Applicant</th><th class="py-3 px-4">Position</th><th class="py-3 px-4">Contact</th><th class="py-3 px-4">AI Match</th><th class="py-3 px-4">Stage</th><th class="py-3 px-4 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">${rows || '<tr><td colspan="6" class="py-8 text-center text-gray-500">No applicants match your search.</td></tr>'}</tbody>
                </table>
            </div>
        `);
    }

    window.setCandidateStage = function (id, newStage) {
        const app = state.applicants.find(a => a.id === id);
        if (!app) return;
        app.stage = newStage;
        save(); render();
        showToast(`Human decision saved: ${app.full_name} moved to "${newStage}".`);
    };

    function renderHrMatch() {
        const c = state.applicants.find(a => a.id === state.selectedApplicantId) || state.applicants[0];
        const r = 52, circ = 2 * Math.PI * r, offset = circ * (1 - c.overall_score / 100);
        const initials = c.full_name.split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();

        return renderShell(`
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <div>
                    <h1 class="text-2xl font-bold text-[#0C0D10]">Semantic JD Matching</h1>
                    <p class="text-xs text-gray-500">Candidate: <strong>${escapeHtml(c.full_name)}</strong> • Position: ${escapeHtml(c.job_title)} • Stage: <span class="text-[#CC0000] font-bold">${escapeHtml(c.stage)}</span></p>
                </div>
                <button onclick="navTo('hr-applicants')" class="px-3.5 py-2 rounded-lg border border-[#CC0000]/40 text-[#CC0000] bg-white text-xs font-semibold">&larr; Back to Applicants</button>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-3 space-y-5">
                    <div class="honda-card p-5 space-y-3 text-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#CC0000] to-[#0C0D10] text-white font-bold flex items-center justify-center">${initials}</div>
                            <div><h2 class="font-bold text-sm">${escapeHtml(c.full_name)}</h2><p class="text-gray-500">${escapeHtml(c.headline)}</p></div>
                        </div>
                        <div class="pt-3 border-t border-gray-100 space-y-1 text-gray-600">
                            <p>${escapeHtml(c.email)}</p><p>${escapeHtml(c.phone)} • ${escapeHtml(c.location)}</p><p>${c.years_experience} yrs exp • ${escapeHtml(c.highest_education)}</p>
                        </div>
                    </div>
                    <div class="honda-card p-5 space-y-2">
                        <h3 class="text-xs font-bold uppercase text-gray-500 mb-2">Matching Toggles</h3>
                        ${renderToggleItem('explainable_badges', state.toggles.explainable_badges)}
                        ${renderToggleItem('sbert_python_bridge', state.toggles.sbert_python_bridge)}
                    </div>
                </div>
                <div class="lg:col-span-6 space-y-5">
                    <div class="honda-card p-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                        <div class="md:col-span-5 flex flex-col items-center">
                            <div class="relative w-36 h-36 flex items-center justify-center">
                                <svg class="w-36 h-36 -rotate-90" viewBox="0 0 128 128">
                                    <circle cx="64" cy="64" r="${r}" stroke="#ECEEF2" stroke-width="11" fill="none"/>
                                    <circle cx="64" cy="64" r="${r}" stroke="#CC0000" stroke-width="11" stroke-linecap="round" fill="none" stroke-dasharray="${circ.toFixed(2)}" stroke-dashoffset="${offset.toFixed(2)}"/>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-3xl font-extrabold">${c.overall_score}%</span>
                                    <span class="text-[10px] font-bold uppercase text-emerald-600">Match Score</span>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-7 space-y-3 text-xs">
                            <div><div class="flex justify-between font-bold mb-1"><span>Skills Alignment</span><span>${c.skills_score}%</span></div><div class="h-2 rounded-full bg-gray-100"><div class="h-full rounded-full bg-[#CC0000]" style="width:${c.skills_score}%"></div></div></div>
                            <div><div class="flex justify-between font-bold mb-1"><span>Experience Fit</span><span>${c.exp_score}%</span></div><div class="h-2 rounded-full bg-gray-100"><div class="h-full rounded-full bg-[#CC0000]" style="width:${c.exp_score}%"></div></div></div>
                            <div><div class="flex justify-between font-bold mb-1"><span>Education Level</span><span>${c.edu_score}%</span></div><div class="h-2 rounded-full bg-gray-100"><div class="h-full rounded-full bg-[#CC0000]" style="width:${c.edu_score}%"></div></div></div>
                        </div>
                    </div>
                    <div class="honda-card p-5 border-l-4 border-l-[#CC0000] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs"><p class="font-bold">Human-in-the-Loop Decision</p><p class="text-gray-600">Override or confirm AI recommendation for ${escapeHtml(c.full_name)}.</p></div>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <button onclick="setCandidateStage('${c.id}','Shortlisted')" class="px-3.5 py-2 rounded-lg bg-[#CC0000] text-white font-bold">Add to Shortlist</button>
                            <button onclick="setCandidateStage('${c.id}','Screening')" class="px-3 py-2 rounded-lg border border-[#0C0D10] font-semibold">Move to Review</button>
                            <button onclick="setCandidateStage('${c.id}','Rejected')" class="px-3 py-2 rounded-lg border border-gray-300 text-gray-600 font-semibold">Not a Fit</button>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-3 honda-card p-5 space-y-4 text-xs">
                    <h2 class="text-sm font-bold">Skills Overlap</h2>
                    <div class="space-y-2">
                        ${c.skills.map(s => `<div><div class="flex justify-between mb-1"><span>${escapeHtml(s)}</span><span class="text-[#CC0000] font-bold">Matched</span></div><div class="h-1.5 rounded-full bg-[#CC0000]"></div></div>`).join('')}
                        ${(c.missing_skills || []).map(s => `<div><div class="flex justify-between mb-1"><span class="text-gray-500">${escapeHtml(s)}</span><span class="text-gray-400">Missing</span></div><div class="h-1.5 rounded-full bg-gray-200"></div></div>`).join('')}
                    </div>
                </div>
            </div>
        `);
    }

    window.addJobSubmit = function (e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        state.jobs.unshift({
            id: 'job_' + Date.now(),
            title: fd.get('title'),
            department: fd.get('department'),
            location: fd.get('location'),
            employment_type: fd.get('employment_type'),
            min_experience: Number(fd.get('min_experience')),
            skills: fd.get('skills'),
            status: fd.get('status'),
            posted_at: 'Dec 02, 2026',
            summary: 'Honda Philippines recruitment requisition.'
        });
        state.showAddJob = false;
        save(); render(); showToast('Job posting created (UI Demo).');
    };

    window.toggleJobStatus = function (id) {
        const j = state.jobs.find(x => x.id === id);
        if (j) j.status = j.status === 'Published' ? 'Closed' : 'Published';
        save(); render(); showToast('Job status updated.');
    };

    window.deleteJob = function (id) {
        state.jobs = state.jobs.filter(x => x.id !== id);
        save(); render(); showToast('Job posting deleted.');
    };

    window.saveEditJob = function (e, id) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const j = state.jobs.find(x => x.id === id);
        if (j) {
            j.title = fd.get('title');
            j.department = fd.get('department');
            j.location = fd.get('location');
            j.skills = fd.get('skills');
            j.status = fd.get('status');
        }
        state.editingJobId = null;
        save(); render(); showToast('Job posting updated.');
    };

    function renderHrJobs() {
        const q = state.filters.jobSearch.toLowerCase();
        const st = state.filters.jobStatus;
        const list = state.jobs.filter(j => (!q || j.title.toLowerCase().includes(q) || j.department.toLowerCase().includes(q)) && (!st || j.status === st));
        const rows = list.map(j => `
            <tr class="hover:bg-[#FEF2F2]/40">
                <td class="py-3.5 px-4"><div class="font-bold text-sm">${escapeHtml(j.title)}</div><div class="text-[11px] text-gray-500">${escapeHtml(j.department)} • ${escapeHtml(j.skills)}</div></td>
                <td class="py-3.5 px-4 text-gray-600">${escapeHtml(j.location)}<div class="text-[11px]">${j.employment_type} • Min ${j.min_experience} yrs</div></td>
                <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold ${j.status === 'Published' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-700'}">${j.status}</span></td>
                <td class="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                    <button onclick="toggleJobStatus('${j.id}')" class="px-2.5 py-1 rounded border border-gray-300 font-semibold">${j.status === 'Published' ? 'Close' : 'Publish'}</button>
                    <button onclick="state.editingJobId=(state.editingJobId==='${j.id}'?null:'${j.id}');render();" class="px-2.5 py-1 rounded border border-[#CC0000]/40 text-[#CC0000] font-semibold">Edit</button>
                    <button onclick="deleteJob('${j.id}')" class="px-2.5 py-1 rounded bg-[#0C0D10] text-white font-semibold">Delete</button>
                </td>
            </tr>
            ${state.editingJobId === j.id ? `
                <tr class="bg-gray-50"><td colspan="4" class="p-4">
                    <form onsubmit="saveEditJob(event,'${j.id}')" class="grid grid-cols-1 sm:grid-cols-5 gap-2 items-end">
                        <input name="title" value="${escapeHtml(j.title)}" required class="px-2.5 py-1.5 rounded border border-gray-300">
                        <input name="department" value="${escapeHtml(j.department)}" required class="px-2.5 py-1.5 rounded border border-gray-300">
                        <input name="location" value="${escapeHtml(j.location)}" required class="px-2.5 py-1.5 rounded border border-gray-300">
                        <input name="skills" value="${escapeHtml(j.skills)}" required class="px-2.5 py-1.5 rounded border border-gray-300">
                        <div class="flex gap-1.5"><select name="status" class="px-2 py-1.5 rounded border border-gray-300 bg-white">${['Published', 'Draft', 'Closed'].map(o => `<option ${j.status === o ? 'selected' : ''}>${o}</option>`).join('')}</select><button type="submit" class="px-3 py-1.5 rounded bg-[#CC0000] text-white font-bold">Save</button></div>
                    </form>
                </td></tr>
            ` : ''}
        `).join('');

        return renderShell(`
            <div class="flex justify-between items-center mb-5">
                <div><h1 class="text-2xl font-bold text-[#0C0D10]">Job Posting Management</h1><p class="text-xs text-gray-500">Add, edit, delete, search, filter, and publish Honda vacancies.</p></div>
                <button onclick="state.showAddJob=!state.showAddJob;render();" class="px-4 py-2 rounded-lg bg-[#CC0000] text-white text-xs font-bold">+ Add Job Opening</button>
            </div>
            ${state.showAddJob ? `
                <form onsubmit="addJobSubmit(event)" class="honda-card p-5 mb-5 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <input name="title" required placeholder="Job Title *" class="px-3 py-2 rounded-lg border border-gray-300">
                    <input name="department" required placeholder="Department *" class="px-3 py-2 rounded-lg border border-gray-300">
                    <input name="location" required value="Santa Rosa, Laguna" class="px-3 py-2 rounded-lg border border-gray-300">
                    <select name="employment_type" class="px-3 py-2 rounded-lg border border-gray-300 bg-white"><option>Full-Time</option><option>Contract</option></select>
                    <input name="min_experience" type="number" value="2" class="px-3 py-2 rounded-lg border border-gray-300">
                    <select name="status" class="px-3 py-2 rounded-lg border border-gray-300 bg-white"><option>Published</option><option>Draft</option></select>
                    <input name="skills" required placeholder="Required skills (comma-separated) *" class="sm:col-span-3 px-3 py-2 rounded-lg border border-gray-300">
                    <div class="sm:col-span-3 text-right"><button type="submit" class="px-5 py-2 rounded-lg bg-[#CC0000] text-white font-bold">Save Posting</button></div>
                </form>
            ` : ''}
            <div class="honda-card p-4 mb-5 flex flex-col sm:flex-row gap-3">
                <input value="${escapeHtml(state.filters.jobSearch)}" oninput="state.filters.jobSearch=this.value;render();" placeholder="Search jobs..." class="flex-1 px-3 py-2 text-xs rounded-lg border border-gray-300">
                <select onchange="state.filters.jobStatus=this.value;render();" class="sm:w-40 px-3 py-2 text-xs rounded-lg border border-gray-300 bg-white">
                    <option value="">All Statuses</option><option ${st === 'Published' ? 'selected' : ''}>Published</option><option ${st === 'Draft' ? 'selected' : ''}>Draft</option><option ${st === 'Closed' ? 'selected' : ''}>Closed</option>
                </select>
            </div>
            <div class="honda-card p-4 mb-5">${renderToggleItem('external_jobstreet_sync', state.toggles.external_jobstreet_sync)}</div>
            <div class="honda-card overflow-x-auto"><table class="w-full text-left text-xs"><thead><tr class="bg-[#0C0D10] text-[11px] uppercase text-gray-300"><th class="py-3 px-4">Role</th><th class="py-3 px-4">Location</th><th class="py-3 px-4">Status</th><th class="py-3 px-4 text-right">Actions</th></tr></thead><tbody class="divide-y divide-gray-100">${rows}</tbody></table></div>
        `);
    }

    window.addInterviewSubmit = function (e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        state.interviews.unshift({
            id: 'int_' + Date.now(),
            applicant_name: fd.get('applicant_name'),
            job_title: fd.get('job_title'),
            scheduled_at: fd.get('scheduled_at'),
            mode: fd.get('mode'),
            interviewer: fd.get('interviewer'),
            location_or_link: fd.get('location_or_link'),
            status: 'Scheduled',
            scorecard: 'Pending Panel Review'
        });
        state.showAddInterview = false;
        save(); render(); showToast('Interview scheduled (UI Demo).');
    };

    function renderHrInterviews() {
        return renderShell(`
            <div class="flex justify-between items-center mb-5">
                <div><h1 class="text-2xl font-bold text-[#0C0D10]">Interviews &amp; Scorecards</h1><p class="text-xs text-gray-500">Schedule onsite or online interviews and record panel feedback.</p></div>
                <button onclick="state.showAddInterview=!state.showAddInterview;render();" class="px-4 py-2 rounded-lg bg-[#CC0000] text-white text-xs font-bold">+ Schedule Interview</button>
            </div>
            ${state.showAddInterview ? `
                <form onsubmit="addInterviewSubmit(event)" class="honda-card p-5 mb-5 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <input name="applicant_name" required placeholder="Applicant Name *" class="px-3 py-2 rounded-lg border border-gray-300">
                    <input name="job_title" required value="Connected Vehicle Systems Engineer" class="px-3 py-2 rounded-lg border border-gray-300">
                    <input name="scheduled_at" required value="Dec 09, 2026 • 1:30 PM" class="px-3 py-2 rounded-lg border border-gray-300">
                    <select name="mode" class="px-3 py-2 rounded-lg border border-gray-300 bg-white"><option>Online</option><option>Onsite</option></select>
                    <input name="interviewer" required value="Honda Hiring Manager" class="px-3 py-2 rounded-lg border border-gray-300">
                    <input name="location_or_link" required value="meet.google.com/honda-ats" class="px-3 py-2 rounded-lg border border-gray-300">
                    <div class="sm:col-span-3 text-right"><button type="submit" class="px-5 py-2 rounded-lg bg-[#CC0000] text-white font-bold">Confirm Schedule</button></div>
                </form>
            ` : ''}
            <div class="honda-card p-4 mb-5">${renderToggleItem('ui_stage_notifications', state.toggles.ui_stage_notifications)}${renderToggleItem('biometric_video_ai', state.toggles.biometric_video_ai)}</div>
            <div class="honda-card overflow-x-auto"><table class="w-full text-left text-xs"><thead><tr class="bg-[#0C0D10] text-[11px] uppercase text-gray-300"><th class="py-3 px-4">Candidate</th><th class="py-3 px-4">Schedule</th><th class="py-3 px-4">Interviewer</th><th class="py-3 px-4">Scorecard</th></tr></thead><tbody class="divide-y divide-gray-100">${state.interviews.map(i => `<tr><td class="py-3.5 px-4 font-bold">${escapeHtml(i.applicant_name)}<div class="text-[11px] font-normal text-gray-500">${escapeHtml(i.job_title)}</div></td><td class="py-3.5 px-4">${escapeHtml(i.scheduled_at)} <span class="px-2 py-0.5 rounded bg-gray-100 text-[10px]">${i.mode}</span></td><td class="py-3.5 px-4 text-gray-600">${escapeHtml(i.interviewer)}<div class="text-[11px]">${escapeHtml(i.location_or_link)}</div></td><td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-full bg-[#FEF2F2] text-[#CC0000] font-semibold">${i.status}</span><div class="text-[11px] text-gray-500 mt-1">${escapeHtml(i.scorecard)}</div></td></tr>`).join('')}</tbody></table></div>
        `);
    }

    function renderHrReports() {
        const funnel = [
            ['Submitted Applications', 45, 100],
            ['AI Screening (>70% Match)', 31, 69],
            ['HR Shortlisted', 14, 31],
            ['Panel Interviews', 8, 18],
            ['Offer Extended', 3, 7],
        ];
        return renderShell(`
            <div class="flex justify-between items-center mb-5">
                <div><h1 class="text-2xl font-bold text-[#0C0D10]">Recruitment Reports &amp; Analytics</h1><p class="text-xs text-gray-500">Funnel conversion metrics &amp; bottleneck tracking.</p></div>
                <button onclick="showToast('Simulated CSV / PDF report export ready.')" class="px-4 py-2 rounded-lg bg-[#0C0D10] text-white text-xs font-semibold">Export Summary Preview</button>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 honda-card p-5 space-y-4">
                    <h2 class="text-sm font-bold">Conversion Funnel (Sample Metrics)</h2>
                    ${funnel.map(([name, cnt, pct]) => `<div><div class="flex justify-between text-xs mb-1"><span class="font-semibold">${name}</span><span class="font-bold">${cnt} (${pct}%)</span></div><div class="h-2.5 rounded-full bg-gray-100"><div class="h-full rounded-full bg-[#CC0000]" style="width:${pct}%"></div></div></div>`).join('')}
                </div>
                <div class="lg:col-span-5 honda-card p-5">
                    <h2 class="text-sm font-bold mb-2">Report Automation Controls</h2>
                    ${renderToggleItem('explainable_badges', state.toggles.explainable_badges)}
                    ${renderToggleItem('smtp_sms_blaster', state.toggles.smtp_sms_blaster)}
                </div>
            </div>
        `);
    }

    function renderHrSettings() {
        const working = Object.entries(state.toggles).filter(([, t]) => t.functional).map(([k, t]) => renderToggleItem(k, t)).join('');
        const nonWorking = Object.entries(state.toggles).filter(([, t]) => !t.functional).map(([k, t]) => renderToggleItem(k, t)).join('');
        return renderShell(`
            <div class="mb-5">
                <h1 class="text-2xl font-bold text-[#0C0D10]">System Feature Toggles &amp; Prototype Boundaries</h1>
                <p class="text-xs text-gray-500 mt-1">Clearly separates simulated frontend UI controls from intentionally non-functioning backend/excluded toggles.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <div class="honda-card p-5"><h2 class="text-sm font-bold text-emerald-700 mb-3">Working Simulated UI Toggles</h2>${working}</div>
                <div class="honda-card p-5 border-l-4 border-l-[#0C0D10]"><h2 class="text-sm font-bold text-gray-700 mb-3">Non-Functioning Toggles (Backend / Out of Scope)</h2>${nonWorking}</div>
            </div>
        `);
    }

    window.submitApplicationForm = function (e) {
        e.preventDefault();
        const fd = new FormData(e.target);
        const job = state.jobs.find(j => j.id === fd.get('job_id')) || state.jobs[0];
        const fileInput = document.getElementById('resume-input');
        const fileName = fileInput?.files?.[0]?.name || 'Uploaded_Resume.pdf';
        const hasResume = Boolean(fileInput?.files?.[0]);
        const score = hasResume ? 82 : 74;

        state.applicants.unshift({
            id: 'app_' + Date.now(),
            full_name: fd.get('full_name'),
            email: state.currentUser.email,
            phone: fd.get('phone'),
            location: fd.get('location'),
            headline: 'Applicant',
            years_experience: 0,
            highest_education: 'See attached resume',
            job_title: job.title,
            skills: ['Resume Screening Pending'],
            missing_skills: [],
            resume_name: fileName,
            overall_score: score,
            skills_score: score - 2,
            exp_score: 78,
            edu_score: 84,
            stage: 'Submitted',
            submitted_at: 'Just Now'
        });
        save(); render();
        showToast('Application sent to Honda HR! Switch to HR Portal to inspect.');
    };

    function renderApply() {
        const u = state.currentUser;
        const pubJobs = state.jobs.filter(j => j.status === 'Published');
        const myApps = state.applicants.filter(a => a.email === u.email);
        return renderShell(`
            <div class="mb-5">
                <h1 class="text-2xl font-bold text-[#0C0D10]">Submit Your Application</h1>
                <p class="text-xs text-gray-500">Signed in as <strong>${escapeHtml(u.name)}</strong> (${escapeHtml(u.email)}).</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <form onsubmit="submitApplicationForm(event)" class="lg:col-span-8 space-y-5 text-xs">
                    <div class="honda-card p-6 space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-gray-100">
                            <span class="w-7 h-7 rounded-lg bg-[#0C0D10] text-white font-bold flex items-center justify-center">1</span>
                            <div><h2 class="text-sm font-bold text-[#0C0D10]">Applicant Information</h2><p class="text-[11px] text-gray-500">Linked to your registered applicant account</p></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2"><label class="block font-semibold mb-1">Full Name *</label><input name="full_name" value="${escapeHtml(u.name)}" required class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                            <div><label class="block font-semibold mb-1">Mobile Number *</label><input name="phone" required value="+63 917 123 4567" class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                            <div><label class="block font-semibold mb-1">City / Location *</label><input name="location" required value="Davao City, Philippines" class="w-full px-3 py-2 rounded-lg border border-gray-300"></div>
                        </div>
                    </div>

                    <div class="honda-card p-6 space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-gray-100">
                            <span class="w-7 h-7 rounded-lg bg-[#CC0000] text-white font-bold flex items-center justify-center">2</span>
                            <div><h2 class="text-sm font-bold text-[#0C0D10]">Target Position</h2><p class="text-[11px] text-gray-500">Select the Honda vacancy you are applying for; details will be reviewed from your resume</p></div>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1">Applying For (Honda Opening) *</label>
                            <select name="job_id" class="w-full px-3 py-2.5 rounded-lg border border-gray-300 bg-white">${pubJobs.map(j => `<option value="${j.id}">${escapeHtml(j.title)} — ${escapeHtml(j.location)}</option>`).join('')}</select>
                        </div>
                    </div>

                    <div class="honda-card p-6 space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-gray-100">
                            <span class="w-7 h-7 rounded-lg bg-[#0C0D10] text-white font-bold flex items-center justify-center">3</span>
                            <div><h2 class="text-sm font-bold text-[#0C0D10]">Resume Upload &amp; Submission Consent</h2><p class="text-[11px] text-gray-500">Digital resume in English (PDF or DOCX)</p></div>
                        </div>
                        <div><label class="block font-semibold mb-1">Resume File (PDF / DOCX)</label><input id="resume-input" type="file" accept=".pdf,.docx" class="w-full px-3 py-2 rounded-lg border border-dashed border-gray-300"></div>
                        <label class="flex items-start gap-2 p-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA]"><input type="checkbox" checked required><span><strong>Data Privacy Consent (RA 10173):</strong> I consent to Honda HR reviewing my application.</span></label>
                        <div class="text-right"><button type="submit" class="px-6 py-2.5 rounded-lg bg-[#CC0000] text-white font-bold">Submit Application to HR &rarr;</button></div>
                    </div>
                </form>
                <div class="lg:col-span-4 space-y-5">
                    <div class="honda-card p-5">
                        <h3 class="text-sm font-bold mb-3">My Applications (${myApps.length})</h3>
                        <div class="space-y-2 text-xs">${myApps.length ? myApps.map(m => `<div class="p-3 rounded border border-gray-100 bg-[#FAFAFB] flex justify-between"><div><p class="font-bold">${escapeHtml(m.job_title)}</p><p class="text-[11px] text-gray-500">${escapeHtml(m.submitted_at)}</p></div><span class="px-2 py-0.5 h-fit rounded-full bg-[#0C0D10] text-white text-[10px]">${escapeHtml(m.stage)}</span></div>`).join('') : '<p class="text-gray-500">No applications sent yet.</p>'}</div>
                    </div>
                    <div class="honda-card p-5">
                        <h3 class="text-sm font-bold mb-2">Applicant Toggles</h3>
                        ${renderToggleItem('privacy_consent_banner', state.toggles.privacy_consent_banner)}
                        ${renderToggleItem('smtp_sms_blaster', state.toggles.smtp_sms_blaster)}
                    </div>
                </div>
            </div>
        `);
    }

    function renderPublicJobs() {
        const q = state.filters.publicJobSearch.toLowerCase();
        const pub = state.jobs.filter(j => j.status === 'Published' && (!q || j.title.toLowerCase().includes(q) || j.skills.toLowerCase().includes(q)));
        return renderShell(`
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-5">
                <div><h1 class="text-2xl font-bold text-[#0C0D10]">Honda Open Career Positions</h1><p class="text-xs text-gray-500">Explore active vacancies before applying.</p></div>
                <button onclick="navTo('apply')" class="px-4 py-2 rounded-lg bg-[#CC0000] text-white text-xs font-bold">Go to Application Form &rarr;</button>
            </div>
            <div class="honda-card p-4 mb-5"><input value="${escapeHtml(state.filters.publicJobSearch)}" oninput="state.filters.publicJobSearch=this.value;render();" placeholder="Search open roles or skills..." class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-300"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">${pub.map(j => `<div class="honda-card p-5 flex flex-col justify-between"><div><span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FEF2F2] text-[#CC0000]">${escapeHtml(j.department)}</span><h2 class="text-base font-bold mt-2">${escapeHtml(j.title)}</h2><p class="text-xs text-gray-500 mt-1">${escapeHtml(j.location)} • Min ${j.min_experience} yrs exp</p><p class="text-xs text-gray-700 mt-3">${escapeHtml(j.summary)}</p><p class="text-xs mt-2"><strong>Skills:</strong> ${escapeHtml(j.skills)}</p></div><div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center text-xs"><span class="text-gray-400">Posted ${escapeHtml(j.posted_at)}</span><button onclick="navTo('apply')" class="px-3.5 py-1.5 rounded-lg bg-[#CC0000] text-white font-semibold">Apply Now &rarr;</button></div></div>`).join('')}</div>
        `);
    }

    window.render = function () {
        const root = document.getElementById('app');
        switch (state.route) {
            case 'auth-hr':
            case 'auth-app-login':
            case 'auth-app-register': root.innerHTML = renderAuth(); break;
            case 'hr-dashboard': root.innerHTML = renderHrDashboard(); break;
            case 'hr-applicants': root.innerHTML = renderHrApplicants(); break;
            case 'hr-match': root.innerHTML = renderHrMatch(); break;
            case 'hr-jobs': root.innerHTML = renderHrJobs(); break;
            case 'hr-interviews': root.innerHTML = renderHrInterviews(); break;
            case 'hr-reports': root.innerHTML = renderHrReports(); break;
            case 'hr-settings': root.innerHTML = renderHrSettings(); break;
            case 'apply': root.innerHTML = renderApply(); break;
            case 'public-jobs': root.innerHTML = renderPublicJobs(); break;
            default: root.innerHTML = renderLanding(); break;
        }
    };

    render();
})();
