@extends('layouts.app')

@section('title', 'Recruitment Analytics & Reports')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <a href="{{ route('hr.dashboard') }}" class="hover:text-[#CC0000]">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Reports &amp; Analytics</span>
            </nav>
            <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Recruitment Funnel &amp; Analytics</h1>
            <p class="text-xs text-gray-500 mt-1">Simulated ATS conversion rates, AI semantic score distribution, and pipeline bottlenecks.</p>
        </div>
        <button type="button" onclick="notifyPreview('CSV / PDF Summary Report export generated (UI Demo).')"
                class="px-4 py-2 rounded-lg bg-[#0C0D10] hover:bg-black text-white text-xs font-semibold shrink-0">
            Export Summary Preview
        </button>
    </div>

    @if(session('module_status'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#0C0D10]">
            {{ session('module_status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-7 honda-card p-5 space-y-4">
            <h2 class="text-sm font-bold text-[#0C0D10]">Pipeline Conversion Funnel (Sample Metrics)</h2>
            @php
                $funnel = [
                    ['stage' => 'Submitted Applications', 'count' => 45, 'pct' => 100],
                    ['stage' => 'AI Screening (>70% Match)', 'count' => 31, 'pct' => 69],
                    ['stage' => 'HR Shortlisted', 'count' => 14, 'pct' => 31],
                    ['stage' => 'Panel Interviews', 'count' => 8, 'pct' => 18],
                    ['stage' => 'Selected / Offer', 'count' => 3, 'pct' => 7],
                ];
            @endphp
            @foreach($funnel as $step)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-800">{{ $step['stage'] }}</span>
                        <span class="font-bold text-[#0C0D10]">{{ $step['count'] }} ({{ $step['pct'] }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full rounded-full bg-[#CC0000]" style="width: {{ $step['pct'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="lg:col-span-5 honda-card p-5">
            <h2 class="text-sm font-bold text-[#0C0D10] mb-2">Analytics Controls</h2>
            <p class="text-[11px] text-gray-500 mb-3">Working UI toggles vs unimplemented automation toggles.</p>
            @include('partials.toggle-item', ['key' => 'explainable_badges', 'toggle' => $toggles['explainable_badges']])
            @include('partials.toggle-item', ['key' => 'smtp_sms_blaster', 'toggle' => $toggles['smtp_sms_blaster']])
        </div>
    </div>
@endsection
