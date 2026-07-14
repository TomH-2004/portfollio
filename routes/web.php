<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));
Route::get('/projects/lxc-host-manager', fn () => view('projects.lxc-host-manager'));
Route::get('/projects/stockshark', fn () => view('projects.stockshark'));
