<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource("tasks",TaskController::class);

ROute::patch('/tasks/{task}/completion',[App\Http\Controllers\TaskController::class, 'updateCompletion'])->name(
     'tasks.updateCompletion');