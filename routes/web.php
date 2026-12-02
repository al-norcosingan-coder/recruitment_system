<?php

use App\Http\Controllers\ApplicantSubmissionController;
use App\Http\Controllers\FrontendModulesController;
use App\Http\Controllers\PortalAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Separate portals for Job Applicants (must register/sign in before applying)
| and HR / Hiring Managers / Admins (separate login to manage jobs, applicants,
| AI semantic matching, interviews, reports, and prototype controls).
|
*/

Route::get('/', [PortalAuthController::class, 'landing'])->name('portal.home');
Route::get('/jobs', [FrontendModulesController::class, 'publicJobs'])->name('jobs.public');
Route::post('/logout', [PortalAuthController::class, 'logout'])->name('portal.logout');

// Applicant Authentication & Protected Application Submission
Route::get('/applicant/register', [PortalAuthController::class, 'showApplicantRegister'])->name('applicant.register');
Route::post('/applicant/register', [PortalAuthController::class, 'registerApplicant'])->name('applicant.register.submit');
Route::get('/applicant/login', [PortalAuthController::class, 'showApplicantLogin'])->name('applicant.login');
Route::post('/applicant/login', [PortalAuthController::class, 'loginApplicant'])->name('applicant.login.submit');

Route::middleware('portal.role:applicant')->group(function () {
    Route::get('/apply', [ApplicantSubmissionController::class, 'create'])->name('apply.create');
    Route::post('/apply', [ApplicantSubmissionController::class, 'store'])->name('apply.store');
});

// Separate HR Portal Login & Protected HR / Hiring Manager / Admin Modules
Route::get('/hr/login', [PortalAuthController::class, 'showHrLogin'])->name('hr.login');
Route::post('/hr/login', [PortalAuthController::class, 'loginHr'])->name('hr.login.submit');

Route::middleware('portal.role:admin,hr_recruiter,hiring_manager')->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [FrontendModulesController::class, 'dashboard'])->name('dashboard');
    Route::get('/applicants', [ApplicantSubmissionController::class, 'hrIndex'])->name('applicants.index');
    Route::get('/match-details/{id?}', [ApplicantSubmissionController::class, 'hrMatchDetails'])->name('match.details');
    Route::post('/applicants/{id}/stage', [ApplicantSubmissionController::class, 'hrUpdateStage'])->name('applicants.stage');

    Route::get('/jobs', [FrontendModulesController::class, 'jobsIndex'])->name('jobs.index');
    Route::post('/jobs', [FrontendModulesController::class, 'jobsStore'])->name('jobs.store');
    Route::post('/jobs/{id}/update', [FrontendModulesController::class, 'jobsUpdate'])->name('jobs.update');
    Route::post('/jobs/{id}/toggle', [FrontendModulesController::class, 'jobsToggleStatus'])->name('jobs.toggle');
    Route::post('/jobs/{id}/delete', [FrontendModulesController::class, 'jobsDelete'])->name('jobs.delete');

    Route::get('/interviews', [FrontendModulesController::class, 'interviewsIndex'])->name('interviews.index');
    Route::post('/interviews', [FrontendModulesController::class, 'interviewsStore'])->name('interviews.store');

    Route::get('/reports', [FrontendModulesController::class, 'reportsIndex'])->name('reports.index');

    Route::get('/settings', [FrontendModulesController::class, 'settingsIndex'])->name('settings.index');
    Route::post('/settings/toggle', [FrontendModulesController::class, 'settingsToggle'])->name('settings.toggle');
});
