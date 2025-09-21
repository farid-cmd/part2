<?php

use Illuminate\Support\Facades\Route;
use App\Filament\Auth\Login;
use App\Http\Controllers\Auth\LoginController;

Route::post('/admin/login', [Login::class, 'authenticate'])
    ->name('filament.admin.auth.login.post');
