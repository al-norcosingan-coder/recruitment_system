<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Applicant Registration — Honda HireAI</title>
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
        <!-- Honda Red & Black Header -->
        <div class="bg-[#0C0D10] px-6 py-5 border-b-4 border-[#CC0000]">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#CC0000] text-white font-bold flex items-center justify-center text-sm">H</span>
                    <div>
                        <p class="text-white font-bold text-sm">Honda <span class="text-[#EF4444]">HireAI</span></p>
                        <p class="text-[11px] text-gray-400">Applicant Account Registration</p>
                    </div>
                </div>
                <a href="{{ route('portal.home') }}" class="text-xs text-gray-400 hover:text-white">&larr; Portals</a>
            </div>
        </div>

        <form method="POST" action="{{ route('applicant.register.submit') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <h1 class="text-lg font-bold text-[#0C0D10]">Create Applicant Account</h1>
                <p class="text-xs text-gray-500 mt-0.5">Step 1: Register an account before sending your application information.</p>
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
                <label for="name" class="block text-xs font-semibold text-gray-800 mb-1">Full Name <span class="text-[#CC0000]">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g., Juan Dela Cruz"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-800 mb-1">Email Address <span class="text-[#CC0000]">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="juan@example.com"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-gray-800 mb-1">Password <span class="text-[#CC0000]">*</span></label>
                <input type="password" id="password" name="password" required placeholder="At least 6 characters"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-gray-800 mb-1">Confirm Password <span class="text-[#CC0000]">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Re-enter password"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-gray-300 focus:border-[#CC0000] focus:ring-2 focus:ring-[#CC0000]/20 outline-none">
            </div>

            <label class="flex items-start gap-2.5 p-3 rounded-lg bg-[#FEF2F2] border border-[#FECACA] cursor-pointer">
                <input type="checkbox" name="privacy_consent" value="1" required class="mt-0.5 rounded border-gray-300 text-[#CC0000] focus:ring-[#CC0000]">
                <span class="text-[11px] text-gray-700 leading-relaxed">
                    I agree to the <strong class="text-[#0C0D10]">RA 10173 Data Privacy</strong> policy for creating my Honda applicant account.
                </span>
            </label>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#CC0000] hover:bg-[#A30000] text-white text-xs font-bold transition-colors">
                Create Account &amp; Continue to Application &rarr;
            </button>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Already have an applicant account?</span>
                <a href="{{ route('applicant.login') }}" class="font-semibold text-[#CC0000] hover:underline">Sign In</a>
            </div>
        </form>
    </div>
</body>
</html>
