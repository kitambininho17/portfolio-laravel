<?php

Route::view('/', 'accueil');
Route::view('/apropos', 'apropos');
Route::view('/competences', 'competences');
Route::view('/projets', 'projets');
Route::view('/contact', 'contact');

use App\Http\Controllers\ContactController;
use App\Models\Message;

Route::get('/admin/messages', function () {
    $messages = Message::latest()->get();
    return view('messages', compact('messages'));
});

Route::post('/contact', [ContactController::class, 'send']);