<?php

use App\Http\Controllers\StudinfoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('studinfos.index');
});

Route::resource('studinfos', StudinfoController::class);
