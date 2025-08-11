<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Queue;
use App\Livewire\QueueDisplay;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/take-queue', Queue::class)->name('take-queue');
Route::get('/queue-display', QueueDisplay::class)->name('queue-display');
