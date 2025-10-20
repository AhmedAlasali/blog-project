<?php

use App\Models\Contact;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriberController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Theme Routes
Route::controller(ThemeController::class)->name('theme.')->group(function() {

Route::get('/','index')->name('index');
Route::get('/category/{id}','category')->name('category');
Route::get('/contact','contact')->name('contact');

});


// subscriber register (store) routes
Route::post('/subscriber/register',[SubscriberController::class,'store'])->name('subscriber-register');

// Contact Routes

Route::post('/contact',[ContactController::class,'store'])->name('contact');


// My Blogs Routes

Route::get('/my-Blogs',[BlogController::class,'my_Blogs'])->name('my-Blogs');

// Blogs Routes

Route::resource('blogs',BlogController::class)->except('index');

// Comments Routes

Route::post('/comment',[CommentController::class,'store'])->name('comment.store');










require __DIR__.'/auth.php';
