@extends('layouts.app')

@section('title', 'System Settings & Prototype Toggles')

@section('content')
    <div class="mb-5">
        <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
            <a href="{{ route('hr.dashboard') }}" class="hover:text-[#CC0000]">Dashboard</a>
            <span>&rsaquo;</span>
            <span class="text-[#CC0000] font-semibold">System Toggles</span>
        </nav>
        <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">System Feature Toggles &amp; Prototype Status</h1>
        <p class="text-xs text-gray-500 mt-1">
            Per Capstone UI/UX Presentation Rules: clearly distinguishes simulated frontend toggles from unfinished/non-functioning backend switches.
        </p>
    </div>

    @if(session('module_status'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#0C0D10]">
            {{ session('module_status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="honda-card p-5">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <h2 class="text-sm font-bold text-[#0C0D10]">Simulated Working Toggles (UI Prototype)</h2>
            </div>
            <p class="text-[11px] text-gray-500 mb-3">Clicking these toggles updates the simulated frontend state immediately.</p>
            <div>
                @foreach($toggles as $key => $toggle)
                    @if($toggle['functional'])
                        @include('partials.toggle-item', ['key' => $key, 'toggle' => $toggle])
                    @endif
                @endforeach
            </div>
        </div>

        <div class="honda-card p-5 border-l-4 border-l-[#0C0D10]">
            <div class="flex items-center gap-2 mb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>
                <h2 class="text-sm font-bold text-[#0C0D10]">Non-Functioning Toggles (Backend / Out of Scope)</h2>
            </div>
            <p class="text-[11px] text-gray-500 mb-3">Intentionally unresponsive switches representing planned backend integrations or excluded scope items.</p>
            <div>
                @foreach($toggles as $key => $toggle)
                    @if(!$toggle['functional'])
                        @include('partials.toggle-item', ['key' => $key, 'toggle' => $toggle])
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection
