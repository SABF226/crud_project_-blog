<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostController;

// La route-ressource => Les routes "post.*"
Route::resource("posts", PostController::class);