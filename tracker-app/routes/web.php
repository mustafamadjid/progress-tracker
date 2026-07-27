<?php

use App\Features\Roadmap\Livewire\DashboardPage;
use App\Features\Roadmap\Livewire\LearningPathPage;
use App\Features\Roadmap\Livewire\LevelDetailPage;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', DashboardPage::class)
    ->name('dashboard');

Route::get('/learning-paths/{learningPath:slug}', LearningPathPage::class)
    ->name('learning-paths.show');

Route::get('/learning-paths/{learningPath:slug}/levels/{level:slug}', LevelDetailPage::class)
    ->name('learning-paths.levels.show');