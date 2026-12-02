<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Applicant Sign In — Honda HireAI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F4F5F7] flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden">
        <div class="bg-[#0C0D10] px-6 py-5 border-b-4 border-[#CC0000]">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#CC0000] text-white font-bold flex items-center justify-center text-sm">H</span>
                    <div>
                        <p class="text-white font-bold text-sm">Honda <span class="text-[#EF4444]">HireAI</span></p>
                        <p class="text-[11px] text-gray-400">Applicant Portal Login</p>
                    </div>
                </div>
                <a href="{{ route('portal.home') }}" class="text-xs text-gray-400 hover:text-white">&larr; Portals</a>
            </div>
        </div>

        <form method="POST" action="{{ route('applicant.login.submit') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <h1 class="text-lg font-bold text-[#0C0D10]">Applicant Sign In</h1>
                <p class="text-xs text-gray-500 mt-0.5">Sign in to submit your application or check your submission status.</p>
            </div>

            @if(session('auth_notice'))
                <div class="p-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-xs text-[#CC0000] font-medium">
                    {{ session('auth_notice') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] text-xs text-[#CC0000]">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-800 mb-1">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="juan@example.com"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-800 mb-1">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
            </div>

            <div class="p-3 rounded-lg bg-[#F4F5F7] border border-gray-200 text-[11px] text-gray-600 flex items-center justify-between gap-2">
                <div>
                    <p class="font-semibold text-[#0C0D10]">Demo Applicant Account:</p>
                    <p><code class="text-[#CC0000]">applicant@honda-ats.test</code> / <code class="text-[#CC0000]">honda123</code></p>
                </div>
                <button type="button"
                        onclick="document.getElementById('email').value='applicant@honda-ats.test';document.getElementById('password').value='honda123';"
                        class="px-2.5 py-1.5 rounded bg-[#0C0D10] hover:bg-black text-white text-[11px] font-semibold shrink-0">
                    Autofill
                </button>
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold transition-colors">
                Sign In as Applicant &rarr;
            </button>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>New applicant?</span>
                <a href="{{ route('applicant.register') }}" class="font-semibold text-[#CC0000] hover:underline">Create an Account</a>
            </div>
        </form>
    </div>
</body>
</html>
