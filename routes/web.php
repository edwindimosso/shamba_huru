<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/', [AdminController::class,'home']);

route::get('/home',[AdminController::class,'index'])->name('home');

Route::get('/create_farm', [AdminController::class,'create_farm']);

Route::post('/add_farm', [AdminController::class,'add_farm']);

Route::get('/view_farm', [AdminController::class,'view_farm']);

Route::get('/delete_room/{id}', [AdminController::class,'delete_room']);

Route::get('/update_farm/{id}', [AdminController::class,'update_farm']);

Route::post('/edit_farm/{id}', [AdminController::class,'edit_farm']);

Route::get('/farm_details/{id}', [HomeController::class,'farm_details']);

Route::post('/add_booking/{id}', [HomeController::class,'add_booking']);

Route::get('/bookings', [AdminController::class,'bookings']);

Route::get('/delete_booking/{id}', [AdminController::class,'delete_booking']);

Route::get('/approve_book/{id}', [AdminController::class,'approve_book']);

Route::get('/reject_book/{id}', [AdminController::class,'reject_book']);

Route::get('/view_gallery', [AdminController::class,'view_gallery']);

Route::post('/upload_gallery', [AdminController::class,'upload_gallery']);

Route::get('/delete_gallery/{id}', [AdminController::class,'delete_gallery']);

Route::post('contact', [HomeController::class,'contact']);

Route::get('about_us', [HomeController::class,'about_us']);

Route::get('our_rooms', [HomeController::class,'our_rooms']);

Route::get('mygallery', [HomeController::class,'mygallery']);

Route::get('contact_us', [HomeController::class,'contact_us']);

Route::get('message', [AdminController::class,'message']);

Route::get('delete_message/{id}', [AdminController::class,'delete_message']);

Route::get('pay', [HomeController::class,'pay']);

Route::post('add_payment', [HomeController::class,'add_payment']);

Route::get('/view_payments', [AdminController::class,'view_payments']);

Route::get('delete_pay/{id}', [AdminController::class,'delete_pay']);