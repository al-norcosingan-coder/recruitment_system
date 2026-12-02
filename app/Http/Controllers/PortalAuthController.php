<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PortalSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Handles separate authentication flows for Job Applicants and HR Personnel.
 */
class PortalAuthController extends Controller
{
    /**
     * Render the Honda Recruitment Portal landing page with Applicant & HR entry points.
     */
    public function landing(Request $request): View
    {
        return view('portal.landing', [
            'currentUser' => PortalSession::currentUser($request),
            'dbReady' => PortalSession::databaseReady(),
        ]);
    }

    /**
     * Show the applicant account registration page.
     */
    public function showApplicantRegister(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfSignedIn($request)) {
            return $redirect;
        }

        return view('auth.applicant-register');
    }

    /**
     * Create a new applicant account before allowing access to the application form.
     */
    public function registerApplicant(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'privacy_consent' => ['accepted'],
        ], [
            'name.required' => 'Please enter your full name to create your applicant account.',
            'privacy_consent.accepted' => 'Please accept the RA 10173 Data Privacy notice.',
        ]);

        $email = strtolower(trim($validated['email']));

        if (PortalSession::databaseReady()) {
            if (User::where('email', $email)->exists()) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors(['email' => 'An account with this email already exists. Please sign in instead.']);
            }

            $user = User::create([
                'name' => trim($validated['name']),
                'email' => $email,
                'role' => User::ROLE_APPLICANT,
                'is_active' => true,
                'privacy_consent_at' => now(),
                'password' => Hash::make($validated['password']),
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('apply.create')
                ->with('auth_success', 'Applicant account created! You can now complete and send your application.');
        }

        $accounts = $request->session()->get('demo_registered_accounts', []);
        if (isset($accounts[$email])) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'An applicant account with this email already exists in this demo session.']);
        }

        $account = [
            'id' => 'demo_' . Str::lower(Str::random(8)),
            'name' => trim($validated['name']),
            'email' => $email,
            'role' => User::ROLE_APPLICANT,
            'password_hash' => Hash::make($validated['password']),
            'source' => 'demo',
        ];
        $accounts[$email] = $account;

        $request->session()->put('demo_registered_accounts', $accounts);
        $request->session()->put('demo_auth_user', collect($account)->except('password_hash')->all());

        return redirect()->route('apply.create')
            ->with('auth_success', 'Applicant account created (UI Demo Session)! You can now complete and send your application.');
    }

    /**
     * Show the applicant sign-in page.
     */
    public function showApplicantLogin(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfSignedIn($request)) {
            return $redirect;
        }

        return view('auth.applicant-login');
    }

    /**
     * Authenticate an applicant account.
     */
    public function loginApplicant(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));

        if (PortalSession::databaseReady()) {
            if (! Auth::attempt(['email' => $email, 'password' => $validated['password']])) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Invalid applicant email or password.']);
            }

            $user = Auth::user();
            if ($user->role !== User::ROLE_APPLICANT) {
                Auth::logout();

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'This account is an HR/Management account. Please use the HR Login page.']);
            }

            $request->session()->regenerate();

            return redirect()->route('apply.create');
        }

        $demoApplicants = [
            'applicant@honda-ats.test' => [
                'id' => 'app_demo_1',
                'name' => 'Maria Clara Santos',
                'email' => 'applicant@honda-ats.test',
                'role' => User::ROLE_APPLICANT,
                'password_hash' => Hash::make('honda123'),
                'source' => 'demo',
            ],
        ];

        $accounts = array_merge($demoApplicants, $request->session()->get('demo_registered_accounts', []));
        $account = $accounts[$email] ?? null;

        if (! $account || ! Hash::check($validated['password'], $account['password_hash'])) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'No matching applicant account found. Please create an applicant account first or use applicant@honda-ats.test / honda123.']);
        }

        $request->session()->put('demo_auth_user', collect($account)->except('password_hash')->all());

        return redirect()->route('apply.create');
    }

    /**
     * Show the separate HR & Hiring Manager login page.
     */
    public function showHrLogin(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->redirectIfSignedIn($request)) {
            return $redirect;
        }

        return view('auth.hr-login');
    }

    /**
     * Authenticate an HR Recruiter, Hiring Manager, or Administrator.
     */
    public function loginHr(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($validated['email']));

        if (PortalSession::databaseReady()) {
            // Auto-create initial demo HR/Admin account only when no HR/admin user exists yet.
            if (
                in_array($email, ['admin@honda-ats.test', 'hr@honda-ats.test', 'manager@honda-ats.test'], true)
                && $validated['password'] === 'honda123'
                && ! User::where('email', $email)->exists()
            ) {
                $roleMap = [
                    'admin@honda-ats.test' => [User::ROLE_ADMIN, 'System Administrator'],
                    'hr@honda-ats.test' => [User::ROLE_HR_RECRUITER, 'Honda HR Recruiter'],
                    'manager@honda-ats.test' => [User::ROLE_HIRING_MANAGER, 'Honda Hiring Manager'],
                ];
                [$roleConst, $displayName] = $roleMap[$email];
                User::create([
                    'name' => $displayName,
                    'email' => $email,
                    'role' => $roleConst,
                    'is_active' => true,
                    'privacy_consent_at' => now(),
                    'password' => Hash::make('honda123'),
                ]);
            }

            if (! Auth::attempt(['email' => $email, 'password' => $validated['password']])) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Invalid HR email or password.']);
            }

            $user = Auth::user();
            if (! PortalSession::isHrRole($user->role)) {
                Auth::logout();

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Applicant accounts cannot access the HR portal. Please use Applicant Sign In.']);
            }

            $request->session()->regenerate();

            return redirect()->route('hr.dashboard');
        }

        $demoHrAccounts = [
            'admin@honda-ats.test' => [
                'id' => 'hr_demo_admin',
                'name' => 'System Administrator',
                'email' => 'admin@honda-ats.test',
                'role' => User::ROLE_ADMIN,
                'password' => 'honda123',
                'source' => 'demo',
            ],
            'hr@honda-ats.test' => [
                'id' => 'hr_demo_1',
                'name' => 'Honda HR Recruiter',
                'email' => 'hr@honda-ats.test',
                'role' => User::ROLE_HR_RECRUITER,
                'password' => 'honda123',
                'source' => 'demo',
            ],
            'manager@honda-ats.test' => [
                'id' => 'hr_demo_2',
                'name' => 'Honda Hiring Manager',
                'email' => 'manager@honda-ats.test',
                'role' => User::ROLE_HIRING_MANAGER,
                'password' => 'honda123',
                'source' => 'demo',
            ],
        ];

        $hr = $demoHrAccounts[$email] ?? null;
        if (! $hr || $validated['password'] !== $hr['password']) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid HR credentials. Try one of the demo accounts shown below.']);
        }

        $request->session()->put('demo_auth_user', collect($hr)->except('password')->all());

        return redirect()->route('hr.dashboard');
    }

    /**
     * Sign out the current portal user while keeping demo submissions intact for HR review.
     */
    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->forget('demo_auth_user');
        $request->session()->regenerateToken();

        return redirect()->route('portal.home')
            ->with('auth_notice', 'You have signed out cleanly.');
    }

    private function redirectIfSignedIn(Request $request): ?RedirectResponse
    {
        $user = PortalSession::currentUser($request);
        if (! $user) {
            return null;
        }

        return redirect()->route(
            PortalSession::isHrRole($user['role']) ? 'hr.dashboard' : 'apply.create'
        );
    }
}
