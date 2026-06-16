<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\HeadStaffController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ResponseProgressController;

Route::get('/', [LandingPageController::class, 'index'])->name('landing-page');



Route::middleware('IsGuest')->group(function () {
    Route::prefix('report')->group(function () {
        Route::post('{id}/comment', [ReportsController::class, 'comment'])->name('report.comment');
        Route::get('create', [ReportsController::class, 'create'])->name('report.create');
        Route::post('store', [ReportsController::class, 'store'])->name('report.store');
        Route::get('/', [ReportsController::class, 'index'])->name('report.index');
        Route::get('article', [ReportsController::class, 'index'])->name('report.article');
        Route::get('show/{id}', [ReportsController::class, 'show'])->name('reports.show');
        Route::get('monitoring', [ReportsController::class, 'showReports'])->name('report.monitoring'); // Daftar laporan user
        Route::get('track/{id}', [ReportsController::class, 'trackProgress'])->name('report.track'); // Track progress pengaduan
        Route::delete('/reports/{id}', [ReportsController::class, 'destroy'])->name('reports.destroy');
        Route::post('/reports/{id}/vote', [ReportsController::class, 'Vote'])->name('report.vote');
        Route::post('/reports/{id}/unvote', [ReportsController::class, 'unvote'])->name('report.unvote');

    });
});

Route::prefix('user')->group(function () {
    Route::get('login', [UserController::class, 'showLogin'])->name('login');
    Route::post('login', [UserController::class, 'loginAuth'])->name('login.process');
    Route::get('register', [UserController::class, 'showRegister'])->name('register');
    Route::post('register', [UserController::class, 'registerAuth'])->name('register.auth');
    Route::post('logout', [UserController::class, 'logout'])->name('logout');
    
});

Route::prefix('password')->group(function () {
    Route::get('reset', [UserController::class, 'showForgotPassword'])->name('password.request');
    Route::post('email', [UserController::class, 'resetPassword'])->name('password.email');
    Route::get('reset/{token}', [UserController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset', [UserController::class, 'updatePassword'])->name('password.update');
});

Route::middleware('IsStaff')->group(function () {
    Route::get('/response', [ResponseController::class, 'index'])->name('staff.response');
    Route::get('/response/detail/{id}', [ResponseController::class, 'show'])->name('response.show');
    Route::post('/response/store/{id}', [ResponseController::class, 'store'])->name('response.status');
    Route::post('/response/reject/{id}', [ResponseController::class, 'reject'])->name('response.reject');
    Route::post('/response/mark-done/{id}', [ResponseController::class, 'markDone'])->name('response.mark-done');
    Route::put('/response/{id}', [ResponseController::class, 'update'])->name('response.update');
    Route::post('/response/progress/{id}', [ResponseProgressController::class, 'store'])->name('response.progress.store');
    // Route::get('/export-reports', [ReportsController::class, 'export'])->name('report.export');
});




    Route::middleware('IsHeadStaff')->group(function () {
        Route::get('/headstaff/dashboard', [HeadStaffController::class, 'dashboard'])->name('headstaff.dashboard');
        Route::get('/headstaff/monitoring', [HeadStaffController::class, 'manageAccount'])->name('headstaff.manage');
        Route::post('/create-account', [HeadStaffController::class, 'CreateAccount'])->middleware(['IsHeadStaff'])->name('headstaff.create');
        Route::delete('/delete-account/{id}', [HeadStaffController::class, 'deleteAccount'])->name('headstaff.delete');
        Route::post('/headstaff/reset/{id}', [HeadStaffController::class, 'resetPassword'])->name('headstaff.reset');

    });
