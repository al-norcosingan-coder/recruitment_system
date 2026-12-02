@extends('layouts.app')

@section('title', 'Honda Open Jobs Board')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <a href="{{ route('portal.home') }}" class="hover:text-[#CC0000]">Portal Home</a>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Open Jobs</span>
            </nav>
            <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Honda Open Career Positions</h1>
            <p class="text-xs text-gray-500 mt-1">Browse active Honda Philippines job postings and proceed to submit your application.</p>
        </div>
        <a href="{{ route('apply.create') }}"
           class="px-4 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold shadow-sm shrink-0">
            Go to Application Form &rarr;
        </a>
    </div>

    <form method="GET" action="{{ route('jobs.public') }}" class="honda-card p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search role, skill, or department..."
               class="flex-1 px-3.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#CC0000] outline-none">
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0C0D10] text-white text-xs font-semibold">Search Openings</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($jobs as $job)
            <div class="honda-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#FEF2F2] text-[#CC0000] border border-[#FECACA]">
                            {{ $job['department'] }}
                        </span>
                        <span class="text-[11px] text-gray-400">{{ $job['employment_type'] }}</span>
                    </div>
                    <h2 class="text-base font-bold text-[#0C0D10] mt-2">{{ $job['title'] }}</h2>
                    <p class="text-xs text-gray-500 mt-1">{{ $job['location'] }} &bull; Min {{ $job['min_experience'] }} yrs experience</p>
                    <p class="text-xs text-gray-700 mt-3"><strong class="text-[#0C0D10]">Required Skills:</strong> {{ $job['skills'] }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-[11px] text-gray-400">Posted {{ $job['posted_at'] }}</span>
                    <a href="{{ route('apply.create') }}"
                       class="px-3.5 py-1.5 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-semibold">
                        Apply Now &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 honda-card p-8 text-center text-xs text-gray-500">
                No matching open positions found.
            </div>
        @endforelse
    </div>
@endsection
