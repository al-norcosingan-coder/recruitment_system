@extends('layouts.app')

@section('title', 'Semantic JD Matching')

@section('content')
    <!-- Top Breadcrumb & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <a href="{{ route('hr.applicants.index') }}" class="inline-flex items-center gap-1 hover:text-[#CC0000] transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Applicants
                </a>
                <span>&rsaquo;</span>
                <span class="text-gray-700 font-medium">{{ $candidate['name'] }}</span>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Match Details</span>
            </nav>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Semantic JD Matching</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0C0D10] text-white">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#CC0000]"></span>
                    Stage: {{ $currentStage ?? 'Submitted' }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Job: <span class="text-gray-800 font-medium">{{ $job['title'] }}</span>
                <span class="mx-1.5">&bull;</span>
                Location: <span class="text-gray-800 font-medium">{{ $job['location'] }}</span>
                <span class="mx-1.5">&bull;</span>
                Posted on {{ $job['posted_at'] }}
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('hr.applicants.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-lg border border-[#CC0000]/30 text-[#CC0000] bg-white hover:bg-[#FEF2F2] transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Applicants
            </a>
            <button type="button" onclick="notifyPreview('Match report link copied for Hiring Manager review.')"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-lg border border-gray-300 text-gray-800 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-3.5 h-3.5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                </svg>
                Share Match
            </button>
            <button type="button" onclick="notifyPreview('Additional match export & audit options.')"
                    class="p-2 rounded-lg border border-gray-300 text-gray-600 bg-white hover:bg-gray-50 transition-colors" aria-label="More options">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z"/>
                </svg>
            </button>
        </div>
    </div>

    @if(session('hr_status'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-semibold text-[#0C0D10]">
            {{ session('hr_status') }}
        </div>
    @endif

    <!-- 3-Column Bento Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- LEFT COLUMN (Candidate Summary, Job Description, Matching Details) -->
        <div class="lg:col-span-3 space-y-5">
            <!-- Candidate Card -->
            <div class="honda-card p-5">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#CC0000] to-[#0C0D10] text-white font-bold text-sm flex items-center justify-center shrink-0 ring-2 ring-[#CC0000]/20">
                            {{ $candidate['initials'] }}
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-[#0C0D10]">{{ $candidate['name'] }}</h2>
                            <p class="text-xs text-gray-600">{{ $candidate['role'] }} &bull; {{ $candidate['experience'] }}</p>
                            <p class="text-[11px] text-gray-400">{{ $candidate['location'] }}</p>
                        </div>
                    </div>
                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                        AI Parsed
                    </span>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 space-y-2.5 text-xs text-gray-600">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate">{{ $candidate['email'] }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $candidate['phone'] }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span class="truncate">{{ $candidate['linkedin'] }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                        </svg>
                        <span class="truncate">{{ $candidate['github'] }}</span>
                    </div>
                </div>

                <button type="button" onclick="notifyPreview('Full parsed resume & profile drawer (Phase 3).')"
                        class="mt-4 w-full py-2 px-3 rounded-lg border border-gray-200 text-xs font-semibold text-[#0C0D10] hover:border-[#CC0000] hover:text-[#CC0000] transition-colors flex items-center justify-center gap-1.5">
                    View Full Profile <span>&rarr;</span>
                </button>
            </div>

            <!-- Job Description Card -->
            <div class="honda-card p-5">
                <div class="flex items-center gap-2 text-xs font-semibold text-gray-500 mb-3">
                    <span class="w-6 h-6 rounded-md bg-[#FEF2F2] text-[#CC0000] flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                    Job Description
                </div>

                <h3 class="text-sm font-bold text-[#0C0D10]">{{ $job['title'] }}</h3>
                <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">{{ $job['summary'] }}</p>

                <p class="text-xs font-bold text-[#0C0D10] mt-4 mb-2">Key Requirements</p>
                <ul class="space-y-1.5 text-xs text-gray-600">
                    @foreach($job['requirements'] as $req)
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#CC0000] mt-1.5 shrink-0"></span>
                            <span>{{ $req }}</span>
                        </li>
                    @endforeach
                </ul>

                <button type="button" onclick="notifyPreview('Opening full Honda Job Description modal.')"
                        class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#CC0000] hover:text-[#A30000]">
                    View Full JD <span>&rarr;</span>
                </button>
            </div>

            <!-- Matching Details Metadata Card -->
            <div class="honda-card p-5">
                <div class="flex items-center gap-2 text-xs font-semibold text-gray-500 mb-3">
                    <span class="w-6 h-6 rounded-md bg-[#FEF2F2] text-[#CC0000] flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </span>
                    Matching Details
                </div>

                <dl class="space-y-2.5 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-gray-500">Matched on</dt>
                        <dd class="font-medium text-gray-900">{{ $meta['matched_on'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-gray-500">Matching Model</dt>
                        <dd class="font-medium text-gray-900">{{ $meta['model'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-gray-500">Similarity Metric</dt>
                        <dd class="font-medium text-gray-900">{{ $meta['similarity'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-gray-500">Confidence Threshold</dt>
                        <dd class="font-medium text-gray-900">{{ $meta['threshold'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-gray-500">Match ID</dt>
                        <dd class="font-mono text-[11px] text-gray-600">{{ $meta['match_id'] }}</dd>
                    </div>
                </dl>

                <!-- Inline AI Matching Toggles (Working Simulated vs Non-Functional) -->
                <div class="mt-4 pt-4 border-t border-gray-100 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-bold text-[#0C0D10]">Explainable Highlights</p>
                            <p class="text-[10px] text-emerald-600">Simulated UI Toggle</p>
                        </div>
                        <button type="button" onclick="toggleLocalSwitch(this)" data-on="true"
                                class="relative inline-flex h-5 w-9 items-center rounded-full bg-[#CC0000] transition-colors shrink-0">
                            <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white shadow translate-x-4 transition-transform"></span>
                        </button>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-bold text-[#0C0D10]">Live SBERT API Sync</p>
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

        <!-- CENTER COLUMN (Overall Match Score, Detailed Breakdown Table, AI Recommendation Bar) -->
        <div class="lg:col-span-6 space-y-5">
            <!-- Overall Match Score Card -->
            <div class="honda-card p-6">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <h2 class="text-base font-bold text-[#0C0D10]">Overall Match Score</h2>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Strong Semantic Match
                    </span>
                </div>

                @php
                    $radius = 52;
                    $circumference = 2 * pi() * $radius;
                    $dashOffset = $circumference * (1 - ($scores['overall'] / 100));
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                    <!-- Circular Gauge -->
                    <div class="md:col-span-5 flex flex-col items-center justify-center">
                        <div class="relative w-36 h-36 flex items-center justify-center">
                            <svg class="w-36 h-36 -rotate-90" viewBox="0 0 128 128">
                                <circle cx="64" cy="64" r="{{ $radius }}" stroke="#ECEEF2" stroke-width="11" fill="none"/>
                                <circle cx="64" cy="64" r="{{ $radius }}"
                                        stroke="#CC0000"
                                        stroke-width="11"
                                        stroke-linecap="round"
                                        fill="none"
                                        stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                                <span class="text-3xl font-extrabold text-[#0C0D10] leading-none">{{ $scores['overall'] }}%</span>
                                <span class="text-[10px] font-bold tracking-wider uppercase text-emerald-600 mt-1.5">Excellent Match</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Top 8% of 248 Honda applicants</p>
                    </div>

                    <!-- Score Breakdown Bars -->
                    <div class="md:col-span-7 space-y-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500">Score Breakdown</h3>

                        @foreach($scores['bars'] as $bar)
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-1.5">
                                    <div>
                                        <p class="text-xs font-bold text-[#0C0D10]">{{ $bar['label'] }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $bar['desc'] }}</p>
                                    </div>
                                    <span class="text-xs font-bold text-[#0C0D10]">{{ $bar['value'] }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#CC0000]" style="width: {{ $bar['value'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Semantic Explanation Callout -->
                <div class="mt-5 px-4 py-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-[#CC0000] text-white flex items-center justify-center shrink-0 mt-0.5 text-[11px] font-bold">i</span>
                    <p class="text-xs text-gray-700 leading-relaxed">
                        <span class="font-semibold text-[#0C0D10]">Semantic Decision Support:</span>
                        This score is computed from contextual understanding of Honda's job criteria and the candidate's resume—not exact keyword filters alone. Final shortlisting remains with HR &amp; Hiring Managers.
                    </p>
                </div>
            </div>

            <!-- Detailed Score Breakdown Table -->
            <div class="honda-card p-6">
                <h2 class="text-base font-bold text-[#0C0D10] mb-4">Detailed Score Breakdown</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
                                <th class="pb-3 pr-3">Category</th>
                                <th class="pb-3 pr-3">What We Look For</th>
                                <th class="pb-3 pr-3">Candidate Strength</th>
                                <th class="pb-3 text-right">Score</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @foreach($detailedBreakdown as $row)
                                <tr>
                                    <td class="py-3.5 pr-3 align-middle">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-8 h-8 rounded-lg bg-[#FEF2F2] text-[#CC0000] flex items-center justify-center font-bold text-[11px] shrink-0">
                                                {{ $row['badge'] }}
                                            </span>
                                            <span class="font-bold text-[#0C0D10]">{{ $row['category'] }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 pr-3 text-gray-500 align-middle max-w-[190px]">
                                        {{ $row['criteria'] }}
                                    </td>
                                    <td class="py-3.5 pr-3 align-middle">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @foreach($row['strengths'] as $tag)
                                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-medium text-[11px]">
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                            @if($row['extra'])
                                                <span class="text-[11px] text-gray-400 font-medium">{{ $row['extra'] }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 text-right align-middle whitespace-nowrap">
                                        <div class="font-bold text-[#0C0D10]">{{ $row['score'] }}%</div>
                                        <div class="text-[11px] font-semibold {{ $row['score'] >= 85 ? 'text-emerald-600' : 'text-[#CC0000]' }}">
                                            {{ $row['rating'] }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bottom AI Recommendation Bar -->
            <div class="honda-card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-l-4 border-l-[#CC0000]">
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-[#0C0D10] text-[#EF4444] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-[#0C0D10]">AI Recommendation</p>
                        <p class="text-xs text-gray-600 mt-0.5">
                            {{ $candidate['name'] }} is a top match for this Honda role. Recommended for HR shortlist review.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if(!empty($applicationId))
                        <form method="POST" action="{{ route('hr.applicants.stage', ['id' => $applicationId]) }}">
                            @csrf
                            <input type="hidden" name="stage" value="shortlisted">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-semibold shadow-sm transition-colors inline-flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Add to Shortlist
                            </button>
                        </form>
                        <form method="POST" action="{{ route('hr.applicants.stage', ['id' => $applicationId]) }}">
                            @csrf
                            <input type="hidden" name="stage" value="screening">
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-lg border border-[#0C0D10] text-[#0C0D10] hover:bg-[#0C0D10] hover:text-white text-xs font-semibold transition-colors">
                                Move to Review
                            </button>
                        </form>
                        <form method="POST" action="{{ route('hr.applicants.stage', ['id' => $applicationId]) }}">
                            @csrf
                            <input type="hidden" name="stage" value="rejected">
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 text-xs font-semibold transition-colors">
                                Not a Fit
                            </button>
                        </form>
                    @else
                        <button type="button" onclick="setStageDecision('Shortlisted')"
                                class="px-4 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-semibold shadow-sm transition-colors inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Add to Shortlist
                        </button>
                        <button type="button" onclick="setStageDecision('Under Review')"
                                class="px-3.5 py-2 rounded-lg border border-[#0C0D10] text-[#0C0D10] hover:bg-[#0C0D10] hover:text-white text-xs font-semibold transition-colors">
                            Move to Review
                        </button>
                        <button type="button" onclick="setStageDecision('Not a Fit')"
                                class="px-3.5 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 text-xs font-semibold transition-colors">
                            Not a Fit
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (Why Matches, Skills Overlap, Similar Candidates) -->
        <div class="lg:col-span-3 space-y-5">
            <!-- Why This Candidate Matches -->
            <div class="honda-card p-5">
                <h2 class="text-sm font-bold text-[#0C0D10] mb-3.5">Why This Candidate Matches</h2>
                <ul class="space-y-3">
                    @foreach($reasons as $reason)
                        <li class="flex items-start gap-2.5 text-xs text-gray-700 leading-relaxed">
                            <span class="w-4 h-4 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <span>{{ $reason }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Skills Overlap -->
            <div class="honda-card p-5">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <h2 class="text-sm font-bold text-[#0C0D10]">Skills Overlap</h2>
                    <div class="flex items-center gap-3 text-[11px] font-medium text-gray-500">
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-[#CC0000]"></span> Matched
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-gray-300"></span> Missing
                        </span>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($skillsOverlap as $skill)
                        <div class="grid grid-cols-12 items-center gap-2 text-xs">
                            <span class="col-span-5 text-gray-700 font-medium truncate">{{ $skill['name'] }}</span>
                            <div class="col-span-5 h-1.5 rounded-full bg-gray-200 overflow-hidden">
                                <div class="h-full rounded-full {{ $skill['score'] > 0 ? 'bg-[#CC0000]' : 'bg-gray-300' }}"
                                     style="width: {{ $skill['score'] }}%"></div>
                            </div>
                            <span class="col-span-2 text-right font-semibold text-gray-800">{{ $skill['score'] }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Similar Candidates -->
            <div class="honda-card p-5">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <h2 class="text-sm font-bold text-[#0C0D10]">Similar Candidates</h2>
                    <a href="{{ route('hr.applicants.index') }}"
                       class="text-xs font-semibold text-[#CC0000] hover:text-[#A30000]">
                        View All &rarr;
                    </a>
                </div>

                <div class="space-y-2.5">
                    @foreach($similarCandidates as $other)
                        <a href="{{ !empty($other['id']) ? route('hr.match.details', ['id' => $other['id']]) : 'javascript:void(0)' }}"
                           @if(empty($other['id'])) onclick="notifyPreview('Sample preview candidate: {{ $other['name'] }} ({{ $other['score'] }}% match).')" @endif
                           class="flex items-center justify-between p-2 rounded-lg hover:bg-[#FEF2F2]/60 transition-colors">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-full bg-[#0C0D10] text-white text-[11px] font-bold flex items-center justify-center">
                                    {{ $other['initials'] }}
                                </span>
                                <span class="text-xs font-semibold text-gray-800">{{ $other['name'] }}</span>
                            </div>
                            <span class="text-xs font-bold text-[#CC0000]">{{ $other['score'] }}%</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function setStageDecision(stage) {
            notifyPreview('Human decision recorded (UI demo): Candidate marked as "' + stage + '".');
        }
        function toggleLocalSwitch(btn) {
            const isOn = btn.getAttribute('data-on') === 'true';
            const next = !isOn;
            btn.setAttribute('data-on', next ? 'true' : 'false');
            btn.classList.toggle('bg-[#CC0000]', next);
            btn.classList.toggle('bg-gray-300', !next);
            const dot = btn.querySelector('span');
            dot.classList.toggle('translate-x-4', next);
            dot.classList.toggle('translate-x-1', !next);
            notifyPreview('Explainable Highlights switched ' + (next ? 'ON' : 'OFF') + ' (Simulated UI).');
        }
    </script>
@endpush
