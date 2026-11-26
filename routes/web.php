<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriberController;

Route::redirect('/', '/subscribers');
Route::resource('subscribers', SubscriberController::class)->except(['show']);
