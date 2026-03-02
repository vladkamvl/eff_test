<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'tasks' => TaskController::class,
]);