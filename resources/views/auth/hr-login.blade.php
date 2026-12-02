<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HR Portal Sign In — Honda HireAI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#0C0D10] flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-[#14161C] rounded-2xl border border-[#23262F] shadow-2xl overflow-hidden">
        <div class="bg-[#0C0D10] px-6 py-5 border-b border-[#23262F] flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-[#CC0000] text-white font-bold flex items-center justify-center text-sm">H</span>
                <div>
                    <p class="text-white font-bold text-sm">Honda <span class="text-[#EF4444]">HireAI</span></p>
                    <p class="text-[11px] text-gray-400">HR &amp; Hiring Manager Portal</p>
                </div>
            </div>
            <a href="{{ route('portal.home') }}" class="text-xs text-gray-400 hover:text-white">&larr; Portals</a>
        </div>

        <form method="POST" action="{{ route('hr.login.submit') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-[#CC0000]/20 text-[#EF4444] mb-1.5">
                    Restricted HR Access
                </span>
                <h1 class="text-lg font-bold text-white">HR Recruiter Sign In</h1>
                <p class="text-xs text-gray-400 mt-0.5">Log in to inspect submitted applicant details, resumes, and AI match scores.</p>
            </div>

            @if(session('auth_notice'))
                <div class="p-3 rounded-lg bg-[#CC0000]/15 border border-[#CC0000]/40 text-xs text-red-200 font-medium">
                    {{ session('auth_notice') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3 rounded-lg bg-[#CC0000]/15 border border-[#CC0000]/40 text-xs text-red-200">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-300 mb-1">HR Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'hr@honda-ats.test') }}" required
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg bg-[#0C0D10] border border-[#2D313D] text-white focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/30 outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-300 mb-1">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter HR password"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg bg-[#0C0D10] border border-[#2D313D] text-white focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/30 outline-none">
            </div>

            <div class="p-3 rounded-lg bg-[#0C0D10] border border-[#23262F] text-[11px] text-gray-400 space-y-2">
                <p class="font-semibold text-gray-200">Demo Accounts (Click to Autofill):</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                    <button type="button" onclick="fillHrDemo('admin@honda-ats.test')"
                            class="text-left px-2.5 py-1.5 rounded bg-[#16181E] hover:bg-[#23262F] border border-[#2D313D] transition-colors">
                        <span class="block font-bold text-white">System Admin</span>
                        <span class="text-[10px] text-[#EF4444]">admin@honda-ats.test</span>
                    </button>
                    <button type="button" onclick="fillHrDemo('hr@honda-ats.test')"
                            class="text-left px-2.5 py-1.5 rounded bg-[#16181E] hover:bg-[#23262F] border border-[#2D313D] transition-colors">
                        <span class="block font-bold text-white">HR Recruiter</span>
                        <span class="text-[10px] text-[#EF4444]">hr@honda-ats.test</span>
                    </button>
                    <button type="button" onclick="fillHrDemo('manager@honda-ats.test')"
                            class="text-left px-2.5 py-1.5 rounded bg-[#16181E] hover:bg-[#23262F] border border-[#2D313D] transition-colors">
                        <span class="block font-bold text-white">Hiring Manager</span>
                        <span class="text-[10px] text-[#EF4444]">manager@honda-ats.test</span>
                    </button>
                </div>
                <p>Default Demo Password: <code class="text-[#EF4444]">honda123</code></p>
            </div>
            <script>
                function fillHrDemo(email) {
                    document.getElementById('email').value = email;
                    document.getElementById('password').value = 'honda123';
                }
            </script>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold transition-colors">
                Sign In to HR Dashboard &rarr;
            </button>

            <div class="pt-3 border-t border-[#23262F] flex items-center justify-between text-xs text-gray-400">
                <span>Applying for a job instead?</span>
                <a href="{{ route('applicant.register') }}" class="font-semibold text-[#EF4444] hover:underline">Applicant Portal</a>
            </div>
        </form>
    </div>
</body>
</html>
