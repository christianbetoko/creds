<?php


use Illuminate\Support\Facades\Route;
use App\Livewire\HomePage;
use App\Livewire\ContactPage;

Route::get('/', HomePage::class)->name('home');
Route::get('/contact', ContactPage::class)->name('contact');

