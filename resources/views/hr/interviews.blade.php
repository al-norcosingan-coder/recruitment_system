@extends('layouts.app')

@section('title', 'Interviews & Scorecards')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <a href="{{ route('hr.dashboard') }}" class="hover:text-[#CC0000]">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Interviews &amp; Scorecards</span>
            </nav>
            <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Interview Scheduling &amp; Scorecards</h1>
            <p class="text-xs text-gray-500 mt-1">Coordinate onsite/online Honda panel interviews and view candidate evaluations.</p>
        </div>
        <button type="button" onclick="document.getElementById('schedule-panel').classList.toggle('hidden')"
                class="px-4 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold shadow-sm shrink-0">
            + Schedule Interview
        </button>
    </div>

    @if(session('module_status'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#0C0D10]">
            {{ session('module_status') }}
        </div>
    @endif

    <form id="schedule-panel" method="POST" action="{{ route('hr.interviews.store') }}" class="hidden honda-card p-5 mb-5 space-y-4">
        @csrf
        <h2 class="text-sm font-bold text-[#0C0D10]">Schedule Candidate Interview (UI Demo)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Applicant Name *</label>
                <input type="text" name="applicant_name" required placeholder="e.g., Marco Reyes"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Applied Position *</label>
                <input type="text" name="job_title" required value="Connected Vehicle Systems Engineer"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Date &amp; Time *</label>
                <input type="text" name="scheduled_at" required value="Dec 08, 2026 • 10:30 AM"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Mode *</label>
                <select name="mode" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white">
                    <option value="Online">Online</option>
                    <option value="Onsite">Onsite</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Interviewer *</label>
                <input type="text" name="interviewer" required value="Honda Hiring Manager"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Room or Meeting Link *</label>
                <input type="text" name="location_or_link" required value="meet.google.com/honda-panel"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#CC0000] text-white text-xs font-bold">
                Confirm Schedule
            </button>
        </div>
    </form>

    <!-- Working vs Non-Functioning Notification Toggles -->
    <div class="honda-card p-4 mb-5">
        @include('partials.toggle-item', ['key' => 'ui_stage_notifications', 'toggle' => $toggles['ui_stage_notifications']])
        @include('partials.toggle-item', ['key' => 'biometric_video_ai', 'toggle' => $toggles['biometric_video_ai']])
    </div>

    <div class="honda-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#0C0D10] text-[11px] font-semibold uppercase tracking-wider text-gray-300">
                        <th class="py-3.5 px-4">Candidate</th>
                        <th class="py-3.5 px-4">Schedule &amp; Mode</th>
                        <th class="py-3.5 px-4">Interviewer &amp; Venue</th>
                        <th class="py-3.5 px-4">Status &amp; Scorecard</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @foreach($interviews as $row)
                        <tr class="hover:bg-[#FEF2F2]/40">
                            <td class="py-4 px-4">
                                <div class="font-bold text-[#0C0D10]">{{ $row['applicant_name'] }}</div>
                                <div class="text-[11px] text-gray-500">{{ $row['job_title'] }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-medium text-gray-800">{{ $row['scheduled_at'] }}</div>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-[10px] font-semibold">{{ $row['mode'] }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-600">
                                <div class="font-medium text-gray-800">{{ $row['interviewer'] }}</div>
                                <div class="text-[11px] text-gray-500">{{ $row['location_or_link'] }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $row['status'] === 'Completed' ? 'bg-emerald-50 text-emerald-700' : 'bg-[#FEF2F2] text-[#CC0000]' }}">
                                    {{ $row['status'] }}
                                </span>
                                <div class="text-[11px] text-gray-600 mt-1">{{ $row['scorecard'] }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
