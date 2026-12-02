@extends('layouts.app')

@section('title', 'Job Posting Management')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div>
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-1.5">
                <a href="{{ route('hr.dashboard') }}" class="hover:text-[#CC0000]">Dashboard</a>
                <span>&rsaquo;</span>
                <span class="text-[#CC0000] font-semibold">Job Postings</span>
            </nav>
            <h1 class="text-2xl font-bold text-[#0C0D10] tracking-tight">Job Posting Management</h1>
            <p class="text-xs text-gray-500 mt-1">Create, search, filter, edit, publish/close, or remove Honda job openings (UI Demo).</p>
        </div>
        <button type="button" onclick="document.getElementById('add-job-panel').classList.toggle('hidden')"
                class="px-4 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold shadow-sm shrink-0">
            + Add New Job Opening
        </button>
    </div>

    @if(session('module_status'))
        <div class="honda-card p-3.5 mb-5 border-l-4 border-l-[#CC0000] bg-[#FEF2F2] text-xs font-medium text-[#0C0D10]">
            {{ session('module_status') }}
        </div>
    @endif

    <!-- Add Job Form Panel -->
    <form id="add-job-panel" method="POST" action="{{ route('hr.jobs.store') }}" class="hidden honda-card p-5 mb-5 space-y-4">
        @csrf
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h2 class="text-sm font-bold text-[#0C0D10]">Create Job Requisition</h2>
            <button type="button" onclick="document.getElementById('add-job-panel').classList.add('hidden')" class="text-xs text-gray-500 hover:text-[#CC0000]">Close</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Job Title *</label>
                <input type="text" name="title" required placeholder="e.g., Fleet IoT Software Engineer"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-[#CC0000] outline-none">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Department *</label>
                <input type="text" name="department" required placeholder="e.g., Engineering &amp; Telematics"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-[#CC0000] outline-none">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Location *</label>
                <input type="text" name="location" required value="Santa Rosa, Laguna"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-[#CC0000] outline-none">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Employment Type</label>
                <select name="employment_type" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white">
                    <option>Full-Time</option>
                    <option>Contract</option>
                    <option>Internship</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Min Experience (Years)</label>
                <input type="number" name="min_experience" value="2" min="0" max="20"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Initial Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-lg border border-gray-300 bg-white">
                    <option value="Published">Published</option>
                    <option value="Draft">Draft</option>
                    <option value="Closed">Closed</option>
                </select>
            </div>
            <div class="sm:col-span-2 lg:col-span-3">
                <label class="block font-semibold text-gray-700 mb-1">Required Skills (comma-separated) *</label>
                <input type="text" name="skills" required placeholder="Python, Laravel, MySQL, REST APIs"
                       class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:border-[#CC0000] outline-none">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold">
                Save Job Posting
            </button>
        </div>
    </form>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('hr.jobs.index') }}" class="honda-card p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search job title, department, or location..."
               class="flex-1 px-3.5 py-2 text-xs rounded-lg border border-gray-300 focus:border-[#CC0000] outline-none">
        <select name="status" class="sm:w-40 px-3 py-2 text-xs rounded-lg border border-gray-300 bg-white">
            <option value="">All Statuses</option>
            @foreach(['Published', 'Draft', 'Closed'] as $st)
                <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0C0D10] text-white text-xs font-semibold">Filter</button>
        @if($search !== '' || $statusFilter !== '')
            <a href="{{ route('hr.jobs.index') }}" class="px-3 py-2 rounded-lg border border-gray-300 text-xs font-semibold text-gray-600 text-center">Reset</a>
        @endif
    </form>

    <!-- Job Board Controls (1 functional vs 1 non-functional toggle) -->
    <div class="honda-card p-4 mb-5">
        @include('partials.toggle-item', ['key' => 'external_jobstreet_sync', 'toggle' => $toggles['external_jobstreet_sync']])
    </div>

    <!-- Jobs Table -->
    <div class="honda-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#0C0D10] text-[11px] font-semibold uppercase tracking-wider text-gray-300">
                        <th class="py-3.5 px-4">Role &amp; Department</th>
                        <th class="py-3.5 px-4">Location &amp; Criteria</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs">
                    @forelse($jobs as $job)
                        <tr class="hover:bg-[#FEF2F2]/40">
                            <td class="py-4 px-4 align-top">
                                <div class="font-bold text-[#0C0D10] text-sm">{{ $job['title'] }}</div>
                                <div class="text-[11px] text-gray-500">{{ $job['department'] }} &bull; Posted {{ $job['posted_at'] }}</div>
                                <div class="text-[11px] text-[#CC0000] font-medium mt-1">Skills: {{ $job['skills'] }}</div>
                            </td>
                            <td class="py-4 px-4 align-top text-gray-600">
                                <div>{{ $job['location'] }}</div>
                                <div class="text-[11px] text-gray-500 mt-0.5">{{ $job['employment_type'] }} &bull; Min {{ $job['min_experience'] }} yrs exp</div>
                            </td>
                            <td class="py-4 px-4 align-top">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $job['status'] === 'Published' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $job['status'] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 align-top text-right whitespace-nowrap space-x-1.5">
                                <form method="POST" action="{{ route('hr.jobs.toggle', ['id' => $job['id']]) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded border border-gray-300 hover:border-[#0C0D10] text-[11px] font-semibold">
                                        {{ $job['status'] === 'Published' ? 'Close' : 'Publish' }}
                                    </button>
                                </form>
                                <button type="button" onclick="document.getElementById('edit-{{ $job['id'] }}').classList.toggle('hidden')"
                                        class="px-2.5 py-1.5 rounded border border-[#CC0000]/40 text-[#CC0000] hover:bg-[#FEF2F2] text-[11px] font-semibold">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('hr.jobs.delete', ['id' => $job['id']]) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded bg-[#0C0D10] hover:bg-[#CC0000] text-white text-[11px] font-semibold">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <tr id="edit-{{ $job['id'] }}" class="hidden bg-gray-50">
                            <td colspan="4" class="p-4">
                                <form method="POST" action="{{ route('hr.jobs.update', ['id' => $job['id']]) }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                                    @csrf
                                    <div>
                                        <label class="block text-[11px] font-semibold mb-1">Title</label>
                                        <input type="text" name="title" value="{{ $job['title'] }}" required class="w-full px-2.5 py-1.5 text-xs rounded border border-gray-300">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold mb-1">Department</label>
                                        <input type="text" name="department" value="{{ $job['department'] }}" required class="w-full px-2.5 py-1.5 text-xs rounded border border-gray-300">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold mb-1">Location</label>
                                        <input type="text" name="location" value="{{ $job['location'] }}" required class="w-full px-2.5 py-1.5 text-xs rounded border border-gray-300">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold mb-1">Skills</label>
                                        <input type="text" name="skills" value="{{ $job['skills'] }}" required class="w-full px-2.5 py-1.5 text-xs rounded border border-gray-300">
                                    </div>
                                    <div class="flex gap-2">
                                        <select name="status" class="px-2 py-1.5 text-xs rounded border border-gray-300 bg-white">
                                            @foreach(['Published', 'Draft', 'Closed'] as $opt)
                                                <option value="{{ $opt }}" {{ $job['status'] === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-3 py-1.5 rounded bg-[#CC0000] text-white text-xs font-bold">Save</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-xs text-gray-500">No job postings match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
