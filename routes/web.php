<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DailyProgressController;
use App\Http\Controllers\WorkItemController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProjectItemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LangController;
use App\Http\Controllers\LocalizationController;

// Route::get('lang/{locale}', function($locale) {
//     dd("Test route works! Locale: " . $locale);
// });
// الصفحة الرئيسية
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index']);

// Clients Routes
Route::resource('clients', ClientController::class)->except(['show']);

// Employees Routes
Route::resource('employees', EmployeeController::class)->except(['show']);

// Work Items Routes
Route::resource('work-items', WorkItemController::class)->except(['show']);

// Projects Routes
Route::resource('projects', ProjectController::class);
Route::get('projects/{project}/progress', [ProjectController::class, 'progress'])->name('projects.progress');

// Project Items Routes
Route::prefix('projects/{project}')->group(function () {
    Route::post('/items', [ProjectItemController::class, 'store'])->name('project-items.store');
    Route::put('/items/{projectItem}', [ProjectItemController::class, 'update'])->name('project-items.update');
    Route::delete('/items/{projectItem}', [ProjectItemController::class, 'destroy'])->name('project-items.destroy');
});

// Daily Progress Routes
Route::resource('daily-progress', DailyProgressController::class)->except(['index', 'show']);

// Reports Routes
Route::get('/progress-report', [App\Http\Controllers\ReportController::class, 'progressReport'])->name('progress.report');

// Language Switching Routes
Route::get('/lang/{locale}', [LocalizationController::class, 'switch'])->name('lang.switch');

// // API Routes
Route::prefix('api')->group(function () {
    Route::get('/project-items/{project}', [App\Http\Controllers\ProjectItemController::class, 'getByProject']);
    // Route::get('/daily-progress/{projectItem}', [DailyProgressController::class, 'getByProjectItem']);
});