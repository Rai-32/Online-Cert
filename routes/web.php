<?php

use App\Http\Controllers\CertificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/certifications');
});

Route::resource('certifications', CertificationController::class)->except(['show']);