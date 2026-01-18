<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accee'); // correspond à resources/views/accee.blade.php
});

Route::get('about', function () {
    return view('about'); 
})
;

Route::get('demande', function () {
    return view('demande'); 
});

Route::get('appeler', function () {
    return view('appeler'); 
});

Route::get('campagnes', function () {
    return view('campagnes'); 
});

Route::get('demandes', function () {
    return view('demandes'); 
});

Route::get('finance', function () {
    return view('finance'); 
});

Route::get('index', function () {
    return view('index'); 
});

Route::get('livraisons', function () {
    return view('livraisons'); 
});

Route::get('citoyen', function () {
    return view('citoyen'); 
});









