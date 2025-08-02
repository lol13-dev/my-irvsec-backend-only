<?php

use App\Models\Support;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Middleware\AccessDeniedAuth;
use App\Http\Controllers\SuccessController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\TheImpactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\RealStoriesController;
use App\Http\Controllers\TakenActionController;
use App\Http\Controllers\ParentalGuideController;
use App\Http\Controllers\Admin\SupportUserController;
use App\Http\Controllers\Backend\DashboardController;


// ROUTE FOR FRONTENDS
Route::get('/', [SupportController::class, 'index'])
    ->name('frontend.index');

Route::get('/the-impact/index', [TheImpactController::class, 'index'])
    ->name('frontend.the-impact.index');

Route::get('/real-stories/index', [RealStoriesController::class, 'index'])
    ->name('frontend.real-stories.index');

Route::get('/parental-guide/index', [ParentalGuideController::class, 'index'])
    ->name('frontend.parental-guide.index');

Route::get('/taken-action/index', [TakenActionController::class, 'index'])
    ->name('frontend.taken-action.index');

// ROUTE FOR FORM SUPPORT FROM CONTACT/RESOURCES PAGE
Route::get('/contact-resources', [FormController::class, 'showForm'])
    ->name('frontend.contact-resources.index');

Route::post('/contact-resources', [FormController::class, 'submitForm'])
    ->name('frontend.contact-resources.submit');

Route::get('/success', [FormController::class, 'showSuccessPage'])
    ->name('frontend.success.index');


// ROUTE FOR ADMINS AND BACKENDS
Route::middleware([AccessDeniedAuth::class])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('backend.dashboard');

    Route::get('admin/supports-users', [SupportUserController::class, 'index'])
        ->name('backend.supports-users.index');

    Route::post('admin/logout', [AuthController::class, 'logout'])
        ->name('backend.auth.logout');

    Route::get('/admin/dashboard', function () {
        return view('backend.dashboard');
    })->name('dashboard');

    Route::get('/admin/supports-users/create', [SupportUserController::class, 'create'])
        ->name('backend.supports-users.create');

    Route::put('/admin/supports-users/{support}', [SupportUserController::class, 'update'])
        ->name('backend.supports-users.update');

    Route::get('admin/supports-users/{support}/edit', [SupportUserController::class, 'edit'])
        ->name('backend.supports-users.edit');

    Route::post('admin/supports-users/update', [SupportUserController::class, 'store'])
        ->name('backend.supports-users.store');

    Route::delete('admin/supports-users/{support}', [SupportUserController::class, 'destroy'])
        ->name('backend.supports-users.destroy');

});

// ROUTE FOR ADMIN LOGIN (OUTSIDE MIDDLEWARE)
Route::get('admin/login', [AuthController::class, 'showLoginForm'])
    ->name('backend.auth.login');

Route::post('admin/login', [AuthController::class, 'login']);



// // ROUTE FOR LANGUAGE-SWITCHERS (NOT USED)
// Route::get('lang/{locale}', [LanguageController::class,'switch'])
// ->name('lang.switch');


// // Route::get('lang/{lang}', function ($lang) {
// //     session(['appLocale' => $lang]);
// //     return redirect()->back();
// // })->name('lang.switch');

