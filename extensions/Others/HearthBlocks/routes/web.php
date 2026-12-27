<?php

use Illuminate\Support\Facades\Route;
use Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages\Show;

Route::group(['middleware' => ['web']], function () {
    Route::get('/pages/{page:slug}', Show::class)->name('hearthblocks.page');
});