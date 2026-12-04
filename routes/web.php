<?php


use Illuminate\Support\Facades\Route;
use App\Livewire\HomePage;
use App\Livewire\ContactPage;
use App\Livewire\AdhesionPage;

Route::get('/', HomePage::class)->name('home');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/adhesion', AdhesionPage::class)->name('adhesion');

