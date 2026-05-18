<?php

use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return view('home');
});

Route::get('/Dashboard', function () {
    return view('Dashboard');
});


Route::get('/about',function (){
    return view('about',['nama' => 'Jihan Putri Ramadhania']);
});

Route::get('/hobby',function (){
    return view('hobby');
});

Route::get('/contact', function () {
    $contact = '082186774958';

    return view('contact', ['contact' =>'082186774958']);
});