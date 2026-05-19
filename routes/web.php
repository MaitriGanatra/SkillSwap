<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\SkillController;
use App\Http\Controllers\User\RequestController;
use App\Http\Controllers\User\BrowseController;
use App\Http\Controllers\User\TopSwappersController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SkillController as AdminSkillController;
use App\Http\Controllers\Admin\RequestController as AdminRequestController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\User\MessageController;
use App\Http\Controllers\User\CertificateController;
use App\Http\Controllers\Admin\ExportController;

/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Default Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('user.dashboard');
})->middleware(['auth'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| AUTH MIDDLEWARE ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');


    /*
    |--------------------------------------------------------------------------
    | SKILLS MODULE
    |--------------------------------------------------------------------------
    */
    Route::get('/user/skills', [SkillController::class, 'index'])
        ->name('user.skills');

    Route::post('/user/skill/store', [SkillController::class, 'store'])
        ->name('user.skill.store');

    Route::delete('/user/skill/{id}', [SkillController::class, 'destroy'])
        ->name('user.skill.delete');


    /*
    |--------------------------------------------------------------------------
    | BROWSE SKILLS
    |--------------------------------------------------------------------------
    */
    Route::get('/user/browse', [BrowseController::class, 'index'])
        ->name('user.browse');

    /*
    |--------------------------------------------------------------------------
    | TOP SWAPPERS
    |--------------------------------------------------------------------------
    */
    Route::get('/user/top-swappers', [TopSwappersController::class, 'index'])
        ->name('user.top-swappers');


    /*
    |--------------------------------------------------------------------------
    | REQUEST SYSTEM
    |--------------------------------------------------------------------------
    */

    Route::get('/user/requests', [RequestController::class, 'index'])
        ->name('user.requests');

    Route::post('/user/request/send/{skill}', [RequestController::class, 'sendRequest'])
        ->name('user.request.send');

    Route::post('/user/request/{id}/accept', [RequestController::class, 'accept'])
        ->name('user.request.accept');

    Route::post('/user/request/{id}/reject', [RequestController::class, 'reject'])
        ->name('user.request.reject');

    Route::post('/user/request/{id}/complete', [RequestController::class, 'complete'])
        ->name('user.request.complete');

    Route::get('/user/certificate/{id}', [CertificateController::class, 'show'])
        ->name('user.certificate');


    /*
    |--------------------------------------------------------------------------
    | MESSAGE CENTER
    |--------------------------------------------------------------------------
    */
    Route::get('/user/messages', [MessageController::class, 'index'])
        ->name('user.messages');

    Route::get('/user/messages/{id}', [MessageController::class, 'show'])
        ->name('user.messages.show');

    Route::post('/user/messages/{id}/send', [MessageController::class, 'send'])
        ->name('user.messages.send');


    /*
    |--------------------------------------------------------------------------
    | USER PROFILE (CUSTOM SYSTEM)
    |--------------------------------------------------------------------------
    */

    Route::get('/user/profile', [UserDashboardController::class, 'profile'])
        ->name('user.profile');

    Route::post('/user/profile/update', [UserDashboardController::class, 'updateProfile'])
        ->name('user.profile.full.update');

    Route::post('/user/password/update', [UserDashboardController::class, 'updatePassword'])
        ->name('user.password.update');

    Route::delete('/user/profile/delete', [ProfileController::class, 'destroy'])
        ->name('user.profile.delete');

    Route::get('/user/profile/export', [ProfileController::class, 'exportData'])
        ->name('user.profile.export');


    /*
    |--------------------------------------------------------------------------
    | LARAVEL DEFAULT PROFILE (Breeze/Fortify)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/users', [UserController::class, 'index'])
        ->name('admin.users');

    Route::get('/skills', [AdminSkillController::class, 'index'])
        ->name('admin.skills');

    Route::get('/requests', [AdminRequestController::class, 'index'])
        ->name('admin.requests');

    Route::get('/certificates', [AdminCertificateController::class, 'index'])
        ->name('admin.certificates');
        

    Route::get('/users/edit/{id}', [UserController::class, 'edit'])
        ->name('admin.users.edit');

    Route::post('/users/update/{id}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])
        ->name('admin.users.delete');

    Route::post('/users/block/{id}', [UserController::class, 'toggleBlock'])
        ->name('admin.users.block');

    Route::get('/export', [ExportController::class, 'index'])
        ->name('admin.export');

    Route::post('/export/download', [ExportController::class, 'download'])
        ->name('admin.export.download');

});


/*
|--------------------------------------------------------------------------
| PUBLIC — Account Recovery (no auth needed)
|--------------------------------------------------------------------------
*/

Route::post('/account/recover', [ProfileController::class, 'recover'])
    ->name('account.recover');


/*
|--------------------------------------------------------------------------
| AUTH FILE
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';