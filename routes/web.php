<?php

use App\Http\Controllers\ArtDetailsController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomepageController::class , "homeRoute"])->name("homepage");

Route::get("main", [MainController::class , "mainRoute"])->name("main");

Route::get("articleDetails/{dettaglio}", [ArtDetailsController::class , "artRoute"])->name("artDetails");