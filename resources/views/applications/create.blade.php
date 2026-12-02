@extends('layouts.app')

@section('title', 'Applicant Application Form')

@section('content')
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <span>Applicant Portal</span>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Application Submission</span>
            </nav>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Submit Your Application</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#CC0000]"></span>
                    Signed in as {{ $currentUser['name'] }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Complete your applicant profile and attach your digital resume (PDF or DOCX) for Honda HR review.
            </p>
        </div>
    </div>

    @if(session('auth_success'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-emerald-600 bg-emerald-50 text-xs font-medium text-emerald-800">
            {{ session('auth_success') }}
        </div>
    @endif

    @if(session('auth_notice'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#CC0000]">
            {{ session('auth_notice') }}
        </div>
    @endif

    @if($lastSubmitted)
        <div class="honda-card p-5 mb-6 border-l-4 border-l-[#CC0000] bg-gradient-to-r from-[#FEF2F2] to-white">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-[#CC0000] text-white">Application Sent to HR</span>
                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-[#0C0D10] text-white">
                            Stage: {{ $lastSubmitted['stage'] }}
                        </span>
                        <span class="text-[11px] font-medium {{ $lastSubmitted['saved_to_db'] ? 'text-emerald-700' : 'text-gray-600' }}">
                            {{ $lastSubmitted['saved_to_db'] ? 'Saved to MySQL Database' : 'UI Demo Session Mode' }}
                        </span>
                    </div>
                    <h2 class="text-sm font-bold text-[#0C0D10]">
                        Thank you, {{ $lastSubmitted['full_name'] }}!
                    </h2>
                    <p class="text-xs text-gray-600 mt-0.5">
                        Your application for <span class="font-semibold text-gray-900">{{ $lastSubmitted['job_title'] }}</span> is now visible in the HR Portal for review.
                    </p>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="honda-card p-4 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2]">
            <p class="text-xs font-bold text-[#CC0000] mb-1">Please fix the following fields:</p>
            <ul class="list-disc list-inside text-xs text-gray-700 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Application Form (Left 8 Columns) -->
        <form action="{{ route('apply.store') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-8 space-y-5">
            @csrf

            <!-- Personal Info Card -->
            <div class="honda-card p-6">
                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-gray-100">
                    <span class="w-7 h-7 rounded-lg bg-[#0C0D10] text-white text-xs font-bold flex items-center justify-center">1</span>
                    <div>
                        <h2 class="text-sm font-bold text-[#0C0D10]">Applicant Information</h2>
                        <p class="text-[11px] text-gray-500">Linked to your registered applicant account</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="full_name" class="block text-xs font-semibold text-gray-800 mb-1.5">
                            Full Name <span class="text-[#CC0000]">*</span>
                        </label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $currentUser['name']) }}" required
                               placeholder="e.g., Juan Dela Cruz"
                               class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-800 mb-1.5">
                            Account Email
                        </label>
                        <input type="email" id="email" value="{{ $currentUser['email'] }}" disabled
                               class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-200 bg-gray-100 text-gray-600 cursor-not-allowed">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold text-gray-800 mb-1.5">
                            Mobile Number <span class="text-[#CC0000]">*</span>
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                               placeholder="+63 917 123 4567"
                               class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none transition">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="location" class="block text-xs font-semibold text-gray-800 mb-1.5">
                            Current City / Location <span class="text-[#CC0000]">*</span>
                        </label>
                        <input type="text" id="location" name="location" value="{{ old('location', 'Davao City, Philippines') }}" required
                               placeholder="Davao City, Philippines"
                               class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none transition">
                    </div>
                </div>
            </div>

            <!-- Target Position Card -->
            <div class="honda-card p-6">
                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-gray-100">
                    <span class="w-7 h-7 rounded-lg bg-[#CC0000] text-white text-xs font-bold flex items-center justify-center">2</span>
                    <div>
                        <h2 class="text-sm font-bold text-[#0C0D10]">Target Position</h2>
                        <p class="text-[11px] text-gray-500">Select the Honda vacancy you are applying for; details will be reviewed from your resume</p>
                    </div>
                </div>

                <div>
                    @php
                        $activeJobKey = old('job_key');
                        if (!$activeJobKey || !isset($jobs[$activeJobKey])) {
                            $activeJobKey = array_key_first($jobs);
                        }
                        $activeJob = $jobs[$activeJobKey];
                    @endphp
                    <label for="job_key" class="block text-xs font-semibold text-gray-800 mb-1.5">
                        Applying For (Honda Opening) <span class="text-[#CC0000]">*</span>
                    </label>
                    <select id="job_key" name="job_key" onchange="updateSelectedJobCard(this.value)"
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 bg-white focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none transition">
                        @foreach($jobs as $key => $job)
                            <option value="{{ $key }}" {{ $activeJobKey === $key ? 'selected' : '' }}>
                                {{ $job['title'] }} — {{ $job['location'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Resume Upload & Privacy Consent Card -->
            <div class="honda-card p-6">
                <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-gray-100">
                    <span class="w-7 h-7 rounded-lg bg-[#0C0D10] text-white text-xs font-bold flex items-center justify-center">3</span>
                    <div>
                        <h2 class="text-sm font-bold text-[#0C0D10]">Resume Upload &amp; Submission Consent</h2>
                        <p class="text-[11px] text-gray-500">Text-based digital resume in English (PDF or DOCX, max 5 MB)</p>
                    </div>
                </div>

                <label for="resume" class="block border-2 border-dashed border-gray-300 hover:border-[#CC0000] rounded-xl p-5 text-center cursor-pointer transition-colors bg-[#FAFAFB]">
                    <div class="w-10 h-10 rounded-full bg-[#FEF2F2] text-[#CC0000] mx-auto flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-[#0C0D10]" id="resume-label">Click to attach resume (PDF or DOCX)</p>
                    <p class="text-[11px] text-gray-400 mt-1">Optional during UI demo &bull; Used by HR for AI-assisted screening</p>
                    <input type="file" id="resume" name="resume" accept=".pdf,.docx" class="hidden"
                           onchange="document.getElementById('resume-label').textContent = this.files[0] ? 'Selected: ' + this.files[0].name : 'Click to attach resume (PDF or DOCX)'">
                </label>

                <div class="mt-4 p-3.5 rounded-lg bg-[#FEF2F2] border border-[#FECACA]">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="privacy_consent" value="1" {{ old('privacy_consent', true) ? 'checked' : '' }} required
                               class="mt-0.5 rounded border-gray-300 text-[#CC0000] focus:ring-[#CC0000]">
                        <span class="text-xs text-gray-700 leading-relaxed">
                            <strong class="text-[#0C0D10]">Data Privacy Consent (RA 10173):</strong>
                            I confirm the information above is accurate and consent to Honda HR reviewing my application.
                        </span>
                    </label>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-end gap-3">
                    <button type="reset"
                            class="px-4 py-2.5 rounded-lg border border-gray-300 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                        Clear Form
                    </button>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold shadow-sm transition-colors inline-flex items-center gap-2">
                        <span>Submit Application to HR</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Right Sidebar Info Cards (4 Columns) -->
        <div class="lg:col-span-4 space-y-5">
            <!-- Selected Job Preview -->
            <div class="honda-card p-5 border-t-4 border-t-[#CC0000]">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#CC0000]">Selected Vacancy</span>
                <h3 id="preview-job-title" class="text-base font-bold text-[#0C0D10] mt-1">
                    {{ $activeJob['title'] }}
                </h3>
                <p id="preview-job-meta" class="text-xs text-gray-500 mt-0.5">
                    {{ $activeJob['department'] }} &bull; {{ $activeJob['location'] }}
                </p>
                <p id="preview-job-summary" class="text-xs text-gray-600 mt-3 leading-relaxed">
                    {{ $activeJob['summary'] }}
                </p>

                <p class="text-xs font-bold text-[#0C0D10] mt-4 mb-2">Target Skills</p>
                <div id="preview-job-skills" class="flex flex-wrap gap-1.5">
                    @foreach($activeJob['required_skills'] as $skill)
                        <span class="px-2 py-0.5 rounded-md bg-[#0C0D10] text-white text-[11px] font-medium">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            <!-- My Submitted Applications -->
            <div class="honda-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-[#0C0D10]">My Applications</h3>
                    <span class="text-[11px] font-semibold text-gray-400">{{ count($myApplications) }} sent</span>
                </div>

                @if(empty($myApplications))
                    <p class="text-xs text-gray-500 leading-relaxed">
                        You have not submitted an application yet. Complete the form on the left to send your details to Honda HR.
                    </p>
                @else
                    <div class="space-y-2.5">
                        @foreach($myApplications as $entry)
                            <div class="p-3 rounded-lg border border-gray-100 bg-[#FAFAFB]">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-[#0C0D10] truncate">{{ $entry['job_title'] }}</p>
                                    <span class="px-2 py-0.5 rounded-full bg-[#0C0D10] text-white text-[10px] font-semibold shrink-0">
                                        {{ $entry['stage'] }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1">Submitted {{ $entry['submitted_at'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Applicant Preferences & Prototype Toggles -->
            <div class="honda-card p-5 space-y-3">
                <h3 class="text-sm font-bold text-[#0C0D10]">Screening Preferences</h3>
                <div class="flex items-center justify-between gap-2 pt-1">
                    <div>
                        <p class="text-xs font-semibold text-[#0C0D10]">Resume Skill Preview</p>
                        <p class="text-[10px] text-emerald-600">Simulated UI Toggle</p>
                    </div>
                    <button type="button" onclick="toggleAppSwitch(this)" data-on="true"
                            class="relative inline-flex h-5 w-9 items-center rounded-full bg-[#CC0000] transition-colors shrink-0">
                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow translate-x-4 transition-transform"></span>
                    </button>
                </div>
                <div class="flex items-center justify-between gap-2 pt-2 border-t border-gray-100">
                    <div>
                        <p class="text-xs font-semibold text-[#0C0D10]">Gov ID / NBI Auto-Verify</p>
                        <p class="text-[10px] text-gray-400">Non-Functional (Backend)</p>
                    </div>
                    <button type="button" aria-disabled="true"
                            class="relative inline-flex h-5 w-9 items-center rounded-full bg-gray-200 opacity-65 cursor-not-allowed shrink-0">
                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow translate-x-1"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleAppSwitch(btn) {
            const isOn = btn.getAttribute('data-on') === 'true';
            const next = !isOn;
            btn.setAttribute('data-on', next ? 'true' : 'false');
            btn.classList.toggle('bg-[#CC0000]', next);
            btn.classList.toggle('bg-gray-300', !next);
            const dot = btn.querySelector('span');
            dot.classList.toggle('translate-x-4', next);
            dot.classList.toggle('translate-x-1', !next);
            notifyPreview('Resume Skill Preview ' + (next ? 'enabled' : 'paused') + ' (Simulated UI).');
        }
        const hondaJobs = @json($jobs);

        function updateSelectedJobCard(key) {
            const job = hondaJobs[key];
            if (!job) return;
            document.getElementById('preview-job-title').textContent = job.title;
            document.getElementById('preview-job-meta').textContent = job.department + ' • ' + job.location;
            document.getElementById('preview-job-summary').textContent = job.summary;

            const skillsContainer = document.getElementById('preview-job-skills');
            skillsContainer.innerHTML = '';
            job.required_skills.forEach(skill => {
                const span = document.createElement('span');
                span.className = 'px-2 py-0.5 rounded-md bg-[#0C0D10] text-white text-[11px] font-medium';
                span.textContent = skill;
                skillsContainer.appendChild(span);
            });
        }
    </script>
@endpush
