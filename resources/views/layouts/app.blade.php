<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Semantic JD Matching') — Honda AI-ATS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        honda: {
                            red: '#CC0000',
                            redDark: '#A30000',
                            redLight: '#FEF2F2',
                            black: '#0C0D10',
                            charcoal: '#16181E',
                            borderDark: '#23262F',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background-color: #F4F5F7;
            color: #111827;
        }
        .honda-card {
            background: #FFFFFF;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(12, 13, 16, 0.04);
        }
        .sidebar-link-active {
            background: linear-gradient(90deg, #CC0000 0%, #9E0000 100%);
            box-shadow: 0 4px 14px rgba(204, 0, 0, 0.35);
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen flex bg-[#F4F5F7]">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/60 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    <!-- Left Sidebar (Honda Carbon Black + Crimson Accent) -->
    <aside id="app-sidebar"
           class="fixed inset-y-0 left-0 z-40 w-60 bg-[#0C0D10] text-gray-300 flex flex-col justify-between border-r border-[#23262F] transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <div>
            <!-- Brand Header -->
            <div class="px-5 py-5 flex items-center justify-between border-b border-[#1D2028]">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-lg bg-[#CC0000] flex items-center justify-center shadow-md shadow-red-900/40 ring-1 ring-white/15">
                        <!-- Stylized Honda Wing / H Mark -->
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 4v16M19 4v16M5 12h14" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-white font-bold text-base tracking-tight">Honda</span>
                            <span class="text-[#EF4444] font-bold text-base tracking-tight">HireAI</span>
                        </div>
                        <p class="text-[10px] uppercase tracking-widest text-gray-500 font-medium">Talent &amp; ATS</p>
                    </div>
                </a>
                <button type="button" class="lg:hidden text-gray-400 hover:text-white" onclick="toggleSidebar()" aria-label="Close menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="px-3 py-4 space-y-1 text-[13px] font-medium">
                @php
                    $portalUser = \App\Support\PortalSession::currentUser(request());
                    $isHrUser = \App\Support\PortalSession::isHrRole($portalUser['role'] ?? null);
                    $isDash = request()->routeIs('hr.dashboard');
                    $isApply = request()->routeIs('apply.*');
                    $isPublicJobs = request()->routeIs('jobs.public');
                    $isHrList = request()->routeIs('hr.applicants.*');
                    $isMatch = request()->routeIs('hr.match.*');
                    $isJobs = request()->routeIs('hr.jobs.*');
                    $isInterviews = request()->routeIs('hr.interviews.*');
                    $isReports = request()->routeIs('hr.reports.*');
                    $isSettings = request()->routeIs('hr.settings.*');

                    if ($isHrUser) {
                        $navItems = [
                            ['label' => 'Dashboard', 'url' => route('hr.dashboard'), 'active' => $isDash, 'badge' => null, 'icon' => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 12a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1v-7z'],
                            ['label' => 'Applicants Inbox', 'url' => route('hr.applicants.index'), 'active' => $isHrList, 'badge' => null, 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['label' => 'Semantic Match', 'url' => route('hr.match.details'), 'active' => $isMatch, 'badge' => 'AI', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                            ['label' => 'Job Postings', 'url' => route('hr.jobs.index'), 'active' => $isJobs, 'badge' => null, 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['label' => 'Interviews', 'url' => route('hr.interviews.index'), 'active' => $isInterviews, 'badge' => null, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                            ['label' => 'Reports', 'url' => route('hr.reports.index'), 'active' => $isReports, 'badge' => null, 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z'],
                            ['label' => 'System Toggles', 'url' => route('hr.settings.index'), 'active' => $isSettings, 'badge' => null, 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                        ];
                    } else {
                        $navItems = [
                            ['label' => 'Apply / My Profile', 'url' => route('apply.create'), 'active' => $isApply, 'badge' => null, 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                            ['label' => 'Open Jobs', 'url' => route('jobs.public'), 'active' => $isPublicJobs, 'badge' => null, 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['label' => 'Portal Home', 'url' => route('portal.home'), 'active' => false, 'badge' => null, 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ];
                    }
                @endphp

                @foreach($navItems as $item)
                    <a href="{{ $item['url'] ?? 'javascript:void(0)' }}"
                       @if(!$item['url']) onclick="notifyPreview('{{ $item['label'] }} module will be wired in upcoming phases.')" @endif
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition-all {{ $item['active'] ? 'sidebar-link-active text-white font-semibold' : 'text-gray-400 hover:text-white hover:bg-[#16181E]' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if($item['badge'])
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-full {{ $item['active'] ? 'bg-black/30 text-white' : 'bg-[#CC0000] text-white' }}">
                                {{ $item['badge'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Bottom Signed-In Profile + Logout -->
        <div class="p-3.5 border-t border-[#1D2028] space-y-2">
            @if($portalUser)
                <div class="flex items-center justify-between px-2.5 py-2 rounded-lg bg-[#14161C] border border-[#23262F]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#CC0000] text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($portalUser['name'], 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white truncate">{{ $portalUser['name'] }}</p>
                            <p class="text-[11px] text-gray-400 truncate uppercase">{{ str_replace('_', ' ', $portalUser['role']) }}</p>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('portal.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-2 px-3 rounded-lg border border-[#2D313D] hover:border-[#CC0000] text-xs font-semibold text-gray-300 hover:text-white transition-colors">
                        Sign Out
                    </button>
                </form>
            @endif
        </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="flex-1 lg:pl-60 flex flex-col min-w-0">
        <!-- Mobile Top Bar -->
        <header class="lg:hidden bg-[#0C0D10] text-white px-4 py-3 flex items-center justify-between border-b border-[#23262F]">
            <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded bg-[#CC0000] flex items-center justify-center font-bold text-sm">H</span>
                <span class="font-bold text-sm">Honda <span class="text-[#EF4444]">HireAI</span></span>
            </div>
            <button type="button" onclick="toggleSidebar()" class="p-1.5 rounded-md text-gray-300 hover:text-white hover:bg-[#1A1C23]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </header>

        <main class="flex-1 p-5 lg:p-6 max-w-[1600px] w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <!-- Lightweight UI Preview Toast -->
    <div id="preview-toast"
         class="fixed bottom-5 right-5 z-50 hidden bg-[#0C0D10] text-white text-xs font-medium px-4 py-3 rounded-lg shadow-xl border border-[#CC0000]/60 flex items-center gap-2.5">
        <span class="w-2 h-2 rounded-full bg-[#CC0000]"></span>
        <span id="preview-toast-msg"></span>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        let toastTimer;
        function notifyPreview(message) {
            const toast = document.getElementById('preview-toast');
            const msg = document.getElementById('preview-toast-msg');
            msg.textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.add('hidden'), 3200);
        }
    </script>
    @stack('scripts')
</body>
</html>
