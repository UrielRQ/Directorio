<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('contacts', 'pages::contacts.index')->name('contacts.index');
    Route::livewire('contacts/create', 'pages::contacts.create')->name('contacts.create');
    Route::livewire('contacts/{contact}/edit', 'pages::contacts.edit')->name('contacts.edit');
});

require __DIR__.'/settings.php';