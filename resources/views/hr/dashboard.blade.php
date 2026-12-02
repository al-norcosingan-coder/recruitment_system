@extends('layouts.app')

@section('title', 'HR Recruitment Dashboard')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <span>HR Portal</span>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Dashboard Overview</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Recruitment Dashboard</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#CC0000]"></span>
                    Role: {{ strtoupper(str_replace('_', ' ', $currentUser['role'] ?? 'hr')) }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Honda Philippines AI-Assisted Recruitment summary, open requisitions, pipeline health, and prototype feature controls.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('hr.jobs.index') }}"
               class="px-3.5 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 text-xs font-semibold text-[#0C0D10]">
                Manage Jobs
            </a>
            <a href="{{ route('hr.applicants.index') }}"
               class="px-4 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-semibold shadow-sm">
                Review Applicants &rarr;
            </a>
        </div>
    </div>

    @if(session('module_status'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#0C0D10]">
            {{ session('module_status') }}
        </div>
    @endif

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="honda-card p-5 border-t-4 border-t-[#CC0000]">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Total Applicants</p>
            <p class="text-3xl font-extrabold text-[#0C0D10] mt-1">{{ $stats['total_applicants'] }}</p>
            <p class="text-[11px] text-emerald-600 font-medium mt-1">Sample + Session Submissions</p>
        </div>
        <div class="honda-card p-5 border-t-4 border-t-[#0C0D10]">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Active Job Postings</p>
            <p class="text-3xl font-extrabold text-[#0C0D10] mt-1">{{ $stats['active_jobs'] }}</p>
            <p class="text-[11px] text-gray-500 mt-1">Published across Honda units</p>
        </div>
        <div class="honda-card p-5 border-t-4 border-t-[#CC0000]">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Avg. Semantic Match</p>
            <p class="text-3xl font-extrabold text-[#CC0000] mt-1">{{ $stats['avg_match'] }}%</p>
            <p class="text-[11px] text-gray-500 mt-1">Weighted AI skill similarity</p>
        </div>
        <div class="honda-card p-5 border-t-4 border-t-[#0C0D10]">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Interviews Scheduled</p>
            <p class="text-3xl font-extrabold text-[#0C0D10] mt-1">{{ $stats['interviews_scheduled'] }}</p>
            <p class="text-[11px] text-gray-500 mt-1">{{ $stats['shortlisted'] }} shortlisted candidates</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <!-- Recent Applicants -->
        <div class="lg:col-span-7 honda-card p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-[#0C0D10]">Recent Candidates &amp; AI Match</h2>
                <a href="{{ route('hr.applicants.index') }}" class="text-xs font-semibold text-[#CC0000] hover:underline">View All &rarr;</a>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($recentApplicants as $app)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-bold text-[#0C0D10]">{{ $app['full_name'] }}</p>
                            <p class="text-[11px] text-gray-500">{{ $app['job_title'] }} &bull; {{ $app['submitted_at'] }}</p>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#FEF2F2] text-[#CC0000] border border-[#FECACA]">
                                {{ $app['overall_score'] }}% Match
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">
                                {{ $app['stage'] }}
                            </span>
                            <a href="{{ route('hr.match.details', ['id' => $app['id']]) }}"
                               class="text-xs font-semibold text-[#CC0000] hover:underline">Inspect</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Prototype Controls (Working vs Non-Functioning Toggles) -->
        <div class="lg:col-span-5 honda-card p-5">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-sm font-bold text-[#0C0D10]">Module Feature Toggles</h2>
                <a href="{{ route('hr.settings.index') }}" class="text-xs font-semibold text-[#CC0000] hover:underline">All Toggles &rarr;</a>
            </div>
            <p class="text-[11px] text-gray-500 mb-3">
                Distinguishes working simulated frontend toggles from non-functioning backend-phase switches.
            </p>
            <div>
                @foreach(array_slice($toggles, 0, 4, true) as $key => $toggle)
                    @include('partials.toggle-item', ['key' => $key, 'toggle' => $toggle])
                @endforeach
                @include('partials.toggle-item', ['key' => 'sbert_python_bridge', 'toggle' => $toggles['sbert_python_bridge']])
                @include('partials.toggle-item', ['key' => 'smtp_sms_blaster', 'toggle' => $toggles['smtp_sms_blaster']])
            </div>
        </div>
    </div>
@endsection
