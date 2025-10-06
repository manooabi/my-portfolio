<?php

use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\EmployerController;
use App\Http\Controllers\Admin\FrontendController;
use App\Http\Controllers\Admin\InstitutionController;
use App\Http\Controllers\Admin\PersonalInfoController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SkillTitleController;
use App\Http\Controllers\Admin\WorkExperienceController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::post('/contact', [FrontendController::class, 'contactSubmit'])->name('frontend.contact.submit');

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

// Logout (POST recommended)
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout')->middleware('auth');

// Admin area (protected)
Route::prefix('admin')->middleware(['auth','admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

        Route::resource('projects', ProjectController::class);
            Route::resource('skills', SkillController::class);
             Route::get('personal-info/edit', [PersonalInfoController::class, 'edit'])->name('personal.edit');
    Route::put('personal-info/update', [PersonalInfoController::class, 'update'])->name('personal.update');
        Route::resource('educations', EducationController::class);
    Route::resource('work-experiences', WorkExperienceController::class);
    Route::resource('employers', EmployerController::class);
    Route::resource('skill-titles', SkillTitleController::class);
    Route::resource('institutions', InstitutionController::class);

    // we'll create resource routes for admin projects later:
    // Route::resource('projects', AdminProjectController::class);
});