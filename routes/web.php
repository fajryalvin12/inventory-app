<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Products\Index;

// Route::get('/', function () {
//     return 'TEST OK';
// });

Route::get('/', Index::class);