<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/premium', function () {
    $ninjas = [
        ["name" => "Mario", "skill" => 75, "id" => 1],
        ["name" => "mervel", "skill" => 60, "id" => 2]
    ];
    return view("premium.index", ["ninjas" => $ninjas]);
});

Route::get('/premium/create', function () {
    return view('premium.create');
});

Route::get('/premium/{id}', function ($id) {
    // fetch record from database
    return view('premium.show', ['id' => $id]);
});
