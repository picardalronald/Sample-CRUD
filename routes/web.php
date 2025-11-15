<?php

use App\Http\Controllers\UserInfoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserInfoController::class, 'overview'])->name('overview');
Route::get('/addinfo', [UserInfoController::class, 'addinfo'])->name('addinfo');
Route::get('/addinfo/{id}/edit', [UserInfoController::class, 'edit'])->name('addinfo.edit');
Route::post('/addinfo', [UserInfoController::class, 'create'])->name('addinfo.create');
Route::post('/addinfo{id}/update', [UserInfoController::class, 'update'])->name('addinfo.update');
Route::post('/addinfo/{id}/delete', [UserInfoController::class, 'delete'])->name('addinfo.delete');