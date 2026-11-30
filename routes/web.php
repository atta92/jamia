<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HadithController;
use App\Http\Controllers\HadithErrorReportController;
use App\Http\Controllers\HadithSearchController;
use App\Http\Controllers\HifzController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PrayerTimesController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

Route::get('/', HomeController::class)->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'storeContact'])->name('contact.store');
Route::get('/hifz', HifzController::class)->name('hifz.show');
Route::get('/admission', [AdmissionController::class, 'create'])->name('admission.create');
Route::post('/admission', [AdmissionController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('admission.store');
Route::get('/api/prayer-times', PrayerTimesController::class)->name('api.prayer-times');
Route::get('/api/hadith/search', HadithSearchController::class)
    ->middleware('throttle:60,1')
    ->name('api.hadith.search');

Route::get('/gallery/photos', [GalleryController::class, 'photos'])->name('gallery.photos');
Route::get('/gallery/videos', [GalleryController::class, 'videos'])->name('gallery.videos');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

Route::get('/hadith', [HadithController::class, 'index'])->name('hadith.index');
Route::get('/hadith/{book}', [HadithController::class, 'book'])->name('hadith.book');
Route::get('/hadith/{book}/search', [HadithController::class, 'search'])->name('hadith.search');
Route::get('/hadith/{book}/{chapter}', [HadithController::class, 'chapter'])
    ->whereNumber('chapter')
    ->name('hadith.chapter');
Route::post('/hadith/error-reports', [HadithErrorReportController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('hadith.error-reports.store');
