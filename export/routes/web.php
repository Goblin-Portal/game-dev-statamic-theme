<?php

use Illuminate\Support\Facades\Route;

// Route::statamic('example', 'example-view', [
//    'title' => 'Example'
// ]);

Route::statamic('sitemap.xml', 'sitemap', [
    'layout' => false,
])->name('sitemap');


Route::statamic('/feed/feed.xml', 'feed', [
    'layout' => false,
])->name('feed');

