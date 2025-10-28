<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Expenses\Http\Controllers\ExpensesController; 

Route::apiResource('expenses', ExpensesController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

