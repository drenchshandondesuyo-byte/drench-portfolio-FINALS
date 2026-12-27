<?php

use App\Http\Controllers\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'projects' => Project::where('user_id', 1)
        ->latest()
        ->get(),
    ]);
})->name('home');


Route::middleware(['auth', 'verified', 'can:manage-portfolio'])->group(function () {


    Route::get('/dashboard', function () {
    $user = request()->user();

    return Inertia::render('Dashboard', [
        'projectCount' => $user->projects()->count(),
        'latestProjects' => $user->projects()
            ->latest()
            ->take(5)
            ->get(),
        ]);
    })->name('dashboard');


    Route::resource('projects', ProjectController::class)
        ->only(['index', 'store', 'update', 'destroy']);

});

require __DIR__.'/settings.php';
