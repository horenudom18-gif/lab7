<?php

use Illuminate\Support\Facades\Route;
use App\Services\Data;

Route::get('/', function () {
    return redirect()->route('contacts.index');
});

Route::get('/contacts', function () {
    $data = Data::$contacts_data;
    $companies_data = Data::$companies_data;

    return view('contacts.index')->with([
        'data' => $data,
        'companies_data' => $companies_data,
    ]);
})->name('contacts.index');

Route::get('/contacts/create', function () {
    return view('contacts.create');
})->name('contacts.create');

Route::get('/contacts/{id}', function ($id) {
    $contactsData = Data::$contacts_data;

    abort_if(!isset($contactsData[$id]), 404);

    return view('contacts.show', [
        'data' => $contactsData[$id]
    ]);
})->name('contacts.show');
