@extends('layouts.app')

@section('title', 'HR Applicants Directory')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <span>HR Portal</span>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Submitted Applicants</span>
            </nav>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Submitted Applicants</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#CC0000]"></span>
                    {{ $dbReady ? 'MySQL Live' : 'UI Demo Session' }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Review applicant details, resumes, and AI-assisted semantic match scores submitted through the Applicant Portal.
            </p>
        </div>

        <a href="{{ route('hr.match.details') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white transition-colors shrink-0">
            Open Semantic Match View &rarr;
        </a>
    </div>

    @if(session('auth_notice'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#CC0000]">
            {{ session('auth_notice') }}
        </div>
    @endif

    <!-- Search & Stage Filter Bar -->
    <form method="GET" action="{{ route('hr.applicants.index') }}" class="honda-card p-4 mb-5 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
        <div class="flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by applicant name, email, or Honda role..."
                   class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
        </div>
        <div>
            <select name="stage" class="w-full sm:w-44 px-3 py-2 text-xs rounded-lg border border-gray-300 bg-white focus:border-[#CC0000] outline-none">
                <option value="">All Stages</option>
                @foreach(['Submitted', 'Screening', 'Shortlisted', 'Interview', 'Rejected'] as $stage)
                    <option value="{{ $stage }}" {{ strtolower($stageFilter) === strtolower($stage) ? 'selected' : '' }}>{{ $stage }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0C0D10] hover:bg-black text-white text-xs font-semibold transition-colors">
            Filter
        </button>
        @if($search !== '' || $stageFilter !== '')
            <a href="{{ route('hr.applicants.index') }}" class="px-3 py-2 rounded-lg border border-gray-300 text-xs font-semibold text-gray-600 text-center hover:bg-gray-50">
                Reset
            </a>
        @endif
    </form>

    <!-- Applicants Table -->
    <div class="honda-card overflow-hidden">
        @if(empty($applicants))
            <div class="p-10 text-center">
                <div class="w-12 h-12 rounded-full bg-[#FEF2F2] text-[#CC0000] mx-auto flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-[#0C0D10]">No Submitted Applicants Yet</h2>
                <p class="text-xs text-gray-500 max-w-md mx-auto mt-1">
                    When an applicant creates an account and submits their information from the Applicant Portal, their profile, skills, and match score will appear here for HR review.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#0C0D10] text-[11px] font-semibold uppercase tracking-wider text-gray-300">
                            <th class="py-3.5 px-4">Applicant</th>
                            <th class="py-3.5 px-4">Applied Position</th>
                            <th class="py-3.5 px-4">Contact &amp; Background</th>
                            <th class="py-3.5 px-4">AI Match</th>
                            <th class="py-3.5 px-4">Stage</th>
                            <th class="py-3.5 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        @foreach($applicants as $row)
                            <tr class="hover:bg-[#FEF2F2]/40 transition-colors">
                                <td class="py-4 px-4 align-top">
                                    <div class="font-bold text-[#0C0D10] text-sm">{{ $row['full_name'] }}</div>
                                    <div class="text-[11px] text-gray-500 mt-0.5">{{ $row['headline'] ?: 'Applicant' }}</div>
                                    <div class="text-[11px] text-gray-400 mt-0.5">Submitted {{ $row['submitted_at'] }}</div>
                                </td>
                                <td class="py-4 px-4 align-top">
                                    <div class="font-semibold text-gray-900">{{ $row['job_title'] }}</div>
                                    <div class="flex flex-wrap gap-1 mt-1.5">
                                        @foreach(array_slice($row['skills'] ?? [], 0, 3) as $skill)
                                            <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-[10px] font-medium">{{ $skill }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-4 px-4 align-top text-gray-600 space-y-0.5">
                                    <div>{{ $row['email'] }}</div>
                                    <div>{{ $row['phone'] ?: 'No phone' }} &bull; {{ $row['location'] ?: 'Philippines' }}</div>
                                    <div class="text-[11px] text-gray-500">
                                        {{ $row['years_experience'] ?? 0 }} yrs exp &bull; {{ $row['highest_education'] ?: 'N/A' }}
                                    </div>
                                    @if(!empty($row['resume_name']))
                                        <div class="text-[11px] font-medium text-[#CC0000]">Resume: {{ $row['resume_name'] }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-[#FEF2F2] text-[#CC0000] border border-[#FECACA]">
                                        {{ $row['overall_score'] }}%
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-top">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">
                                        {{ $row['stage'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-top text-right whitespace-nowrap">
                                    <a href="{{ route('hr.match.details', ['id' => $row['id']]) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-semibold transition-colors">
                                        Check Info &amp; Match &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
