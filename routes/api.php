<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\admin\ContactMessageController;
use App\Http\Controllers\admin\FreeConsultationController;

Route::get('/home',[WebsiteController::class,'index']);
Route::get('/about-us',[WebsiteController::class,'about']);
Route::get('/settings',[WebsiteController::class,'settings']);
Route::get('/sliders',[WebsiteController::class,'sliders']);
Route::get('/facilities',[WebsiteController::class,'facilities']);
Route::get('/visa-type',[WebsiteController::class,'visaType']);
Route::get('/visa-type/{slug}',[WebsiteController::class,'visaByType']);
Route::get('/visa-detail/{slug}',[WebsiteController::class,'visaDetail']);
Route::get('/visa-instruction',[WebsiteController::class,'visaInstruction']);
Route::get('/partners',[WebsiteController::class,'partners']);
Route::get('/blog-front',[WebsiteController::class,'blogHome']);
Route::get('/blogs',[WebsiteController::class,'blogs']);
Route::get('/blog-details/{slug}',[WebsiteController::class,'blogDetails']);
Route::get('/recent-blogs',[WebsiteController::class,'getRecentPosts']);
Route::get('/testimonials',[WebsiteController::class,'testimonial']);
Route::post('/newsletter-store-front',[WebsiteController::class,'newsLetterFront']);
Route::get('/faqs-home',[WebsiteController::class,'faqHome']);
Route::get('/faqs',[WebsiteController::class,'faqsByCategory']);
Route::controller(ContactMessageController::class)->group(function () {
    Route::post('/contact-message-store', 'store');
});
Route::post('/free-consultation-message-store',[FreeConsultationController::class,'store']);

