<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\SitesController;

Route::get('/', function () {
    return view('index');
});
Route::get('/projects', [ProjectsController::class, 'index'])->name('projects.index');

Route::get('/projects_nieuw', [ProjectsController::class, 'create']);
Route::get('/sites', [SitesController::class, 'index'])->name('sites.index');


Route::get('/sites_nieuw', [SitesController::class, 'create'])->name('sites.create');
Route::post('/sites', [SitesController::class, 'store'])->name('sites.store');

Route::get('/projects_nieuw', [ProjectsController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectsController::class, 'store'])->name('projects.store');

Route::get('/sites/{id}/edit', [SitesController::class, 'edit'])->name('sites.edit');
Route::put('/sites/{id}', [SitesController::class, 'update'])->name('sites.update');

Route::get('/projects/{id}/edit', [ProjectsController::class, 'edit'])->name('projects.edit');
Route::put('/projects/{id}', [ProjectsController::class, 'update'])->name('projects.update');

Route::delete('/sites/{id}', [SitesController::class, 'destroy'])->name('sites.destroy');
Route::delete('/projects/{id}', [ProjectsController::class, 'destroy'])->name('projects.destroy');



