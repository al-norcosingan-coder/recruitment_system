<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Resolves the active portal user and storage mode (MySQL vs UI Demo Session).
 */
class PortalSession
{
    public static function databaseReady(): bool
    {
        try {
            DB::connection()->getPdo();

            return Schema::hasTable('users')
                && Schema::hasTable('applications')
                && Schema::hasTable('job_postings');
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Return the currently signed-in portal user as an associative array, or null.
     */
    public static function currentUser(Request $request): ?array
    {
        if (Auth::check()) {
            $user = Auth::user();

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role ?? User::ROLE_APPLICANT,
                'source' => 'mysql',
            ];
        }

        $demoUser = $request->session()->get('demo_auth_user');

        return is_array($demoUser) ? $demoUser : null;
    }

    public static function isHrRole(?string $role): bool
    {
        return in_array($role, [
            User::ROLE_ADMIN,
            User::ROLE_HR_RECRUITER,
            User::ROLE_HIRING_MANAGER,
        ], true);
    }
}
