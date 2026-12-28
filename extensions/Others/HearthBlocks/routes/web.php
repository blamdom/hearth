<?php

use Illuminate\Support\Facades\Route;
use Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages\Edit;
use Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages\Show;

Route::group(['middleware' => ['web']], function () {
    Route::get('/pages/{page:slug}', Show::class)->name('hearthblocks.page');
    Route::get('/pages/{page:slug}/edit', Edit::class)->name('hearthblocks.edit');
});