<?php

declare(strict_types=1);

use App\Modules\Books\Infra\Controllers\AuthorController;
use App\Modules\Books\Infra\Controllers\BookController;
use App\Modules\Books\Infra\Controllers\ReportController;
use App\Modules\Books\Infra\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::pattern('book', '[0-9]+');
Route::pattern('author', '[0-9]+');
Route::pattern('subject', '[0-9]+');
Route::pattern('report', '[0-9]+');

Route::redirect('/', '/books');

Route::resource('books', BookController::class);
Route::resource('authors', AuthorController::class)->except('show');
Route::resource('subjects', SubjectController::class)->except('show');

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
Route::get('/reports/{report}/status', [ReportController::class, 'status'])->name('reports.status');
