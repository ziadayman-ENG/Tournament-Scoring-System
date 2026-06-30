<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ScoreController;

#Route::get('/', function () {
 #   return view('welcome');
#});


Route::get('/', [TournamentController::class, 'leaderboard'])
    ->name('tournament.leaderboard');

Route::get('/events/{event}/enter-result', [TournamentController::class, 'showResultForm'])
    ->name('tournament.enter-result.show');

Route::post('/events/{event}/enter-result', [TournamentController::class, 'storeResult'])
    ->name('tournament.enter-result.store');

    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
Route::get('/teams/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
Route::put('/teams/{team}', [TeamController::class, 'update'])->name('teams.update');
Route::delete('/teams/{team}', [TeamController::class, 'destroy'])->name('teams.destroy');

Route::get('/participants', [ParticipantController::class, 'index'])->name('participants.index');
Route::get('/participants/create', [ParticipantController::class, 'create'])->name('participants.create');
Route::post('/participants', [ParticipantController::class, 'store'])->name('participants.store');
Route::get('/participants/{participant}/edit', [ParticipantController::class, 'edit'])->name('participants.edit');
Route::put('/participants/{participant}', [ParticipantController::class, 'update'])->name('participants.update');
Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

// Scores
Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');
Route::get('/scores/create', [ScoreController::class, 'create'])->name('scores.create');
Route::post('/scores', [ScoreController::class, 'store'])->name('scores.store');
Route::get('/scores/{result}/edit', [ScoreController::class, 'edit'])->name('scores.edit');
Route::put('/scores/{result}', [ScoreController::class, 'update'])->name('scores.update');
Route::delete('/scores/{result}', [ScoreController::class, 'destroy'])->name('scores.destroy');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/tournament/winners', [TournamentController::class, 'winners'])
    ->name('tournament.winners');