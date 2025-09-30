<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\AdminAuthController;
use App\Http\Controllers\admin\VisaController;
use App\Http\Controllers\admin\FAQController;
use App\Http\Controllers\admin\OfficeController;
use App\Http\Controllers\admin\PartnerController;
use App\Http\Controllers\admin\ServiceController;
use App\Http\Controllers\admin\TestimonialController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\SliderController;
use App\Http\Controllers\admin\NewsletterController;
use App\Http\Controllers\admin\FacilityController;
use App\Http\Controllers\admin\VisaImigrationInstructionController;
use App\Http\Controllers\admin\ContactMessageController;
use App\Http\Controllers\admin\FreeConsultationController;
use App\Http\Controllers\admin\CareerController;


Route::get('/admin/login',[AdminAuthController::class,'index'])->name('admin.login.index');
Route::get('/',[AdminAuthController::class,'index'])->name('admin.login.index');
Route::post('/admin/login-submit',[AdminAuthController::class,'login'])->name('admin.login');

Route::middleware('auth:web')->prefix('admin')->group(function (){
    Route::get('/dashboard', [DashboardController::class,'index'])->name('admin.dashboard');
    Route::controller(VisaController::class)->group(function () {
        Route::get('/visa-types', 'visaTypeIndex')->name('admin.visa.visa_type.index');
        Route::post('/store-visa-type', 'visaTypeStore')->name('admin.visa.visa_type.store');
        Route::put('/update-visa-type/{id}', 'visaTypeUpdate')->name('admin.visa.visa_type.update');
        Route::delete('/destroy-visa-type/{id}', 'visaTypeDestroy')->name('admin.visa.visa_type.destroy');
        Route::get('/visas', 'index')->name('admin.visa.index');
        Route::get('/create-visa', 'create')->name('admin.visa.create');
        Route::post('/store-visa', 'store')->name('admin.visa.store');
        Route::get('/edit-visa/{slug}', 'edit')->name('admin.visa.edit');
        Route::put('/update-visa/{id}', 'update')->name('admin.visa.update');
        Route::delete('/destroy-visa/{id}', 'destroy')->name('admin.visa.destroy');
    });
    Route::controller(BlogController::class)->group(function () {
        Route::get('/blogs', 'index')->name('admin.blog.index');
        Route::post('/store-blog', 'store')->name('admin.blog.store');
        Route::put('/update-blog/{id}', 'update')->name('admin.blog.update');
        Route::delete('/destroy-blog/{id}', 'destroy')->name('admin.blog.destroy');
    });
    Route::controller(FAQController::class)->group(function () {
        Route::get('/faq-categories', 'faqCategoryIndex')->name('admin.faq.faq_category.index');
        Route::post('/store-faq-category', 'faqCategoryStore')->name('admin.faq.faq_category.store');
        Route::put('/update-faq-category/{id}', 'faqCategoryUpdate')->name('admin.faq.faq_category.update');
        Route::delete('/destroy-faq-category/{id}', 'faqCategoryDestroy')->name('admin.faq.faq_category.destroy');
        Route::get('/faqs', 'index')->name('admin.faq.index');
        Route::post('/store-faq', 'store')->name('admin.faq.store');
        Route::put('/update-faq/{id}', 'update')->name('admin.faq.update');
        Route::delete('/destroy-faq/{id}', 'destroy')->name('admin.faq.destroy');
    });
    Route::controller(OfficeController::class)->group(function () {
        Route::get('/offices', 'index')->name('admin.office.index');
        Route::post('/store-office', 'store')->name('admin.office.store');
        Route::put('/update-office/{id}', 'update')->name('admin.office.update');
        Route::delete('/destroy-office/{id}', 'destroy')->name('admin.office.destroy');
    });
    Route::controller(PartnerController::class)->group(function () {
        Route::get('/partners', 'index')->name('admin.partner.index');
        Route::post('/store-partner', 'store')->name('admin.partner.store');
        Route::put('/update-partner/{id}', 'update')->name('admin.partner.update');
        Route::delete('/destroy-partner/{id}', 'destroy')->name('admin.partner.destroy');
    });
    Route::controller(ServiceController::class)->group(function () {
        Route::get('/service-types', 'serviceTypeIndex')->name('admin.service.service_type.index');
        Route::post('/store-service-type', 'serviceTypeStore')->name('admin.service.service_type.store');
        Route::put('/update-service-type/{id}', 'serviceTypeUpdate')->name('admin.service.service_type.update');
        Route::delete('/destroy-service-type/{id}', 'serviceTypeDestroy')->name('admin.service.service_type.destroy');
        Route::get('/services', 'index')->name('admin.service.index');
        Route::post('/store-service', 'store')->name('admin.service.store');
        Route::put('/update-service/{id}', 'update')->name('admin.service.update');
        Route::delete('/destroy-service/{id}', 'destroy')->name('admin.service.destroy');
    });
    Route::controller(TestimonialController::class)->group(function () {
        Route::get('/testimonials', 'index')->name('admin.testimonial.index');
        Route::post('/store-testimonial', 'store')->name('admin.testimonial.store');
        Route::put('/update-testimonial/{id}', 'update')->name('admin.testimonial.update');
        Route::delete('/destroy-testimonial/{id}', 'destroy')->name('admin.testimonial.destroy');
    });
    Route::controller(SettingController::class)->group(function () {
        Route::get('/setting', 'index')->name('admin.setting.index');
        Route::put('/update-setting', 'update')->name('admin.setting.update');
        Route::put('/update-about-us', 'aboutUsUpdate')->name('admin.about_us.update');
        Route::put('/update-mission', 'missionUpdate')->name('admin.mission.update');
        Route::put('/update-vision', 'visionUpdate')->name('admin.vision.update');
        Route::put('/update-goal', 'goalUpdate')->name('admin.goal.update');
        Route::put('/update-success', 'successUpdate')->name('admin.success.update');
    });
    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index')->name('admin.user.index');
        Route::post('/store-user', 'store')->name('admin.user.store');
        Route::put('/update-user/{id}', 'update')->name('admin.user.update');
        Route::delete('/destroy-user/{id}', 'destroy')->name('admin.user.destroy');
        Route::get('/user-profile', 'profile')->name('admin.user.profile');
        Route::put('/user-profile-image-update', 'profileImageUpdate')->name('admin.user.profile.image.update');
        Route::put('/user-profile-update', 'profileUpdate')->name('admin.user.profile.update');
    });
    Route::controller(SliderController::class)->group(function () {
        Route::get('/sliders', 'index')->name('admin.slider.index');
        Route::post('/store-slider', 'store')->name('admin.slider.store');
        Route::put('/update-slider/{id}', 'update')->name('admin.slider.update');
        Route::delete('/destroy-slider/{id}', 'destroy')->name('admin.slider.destroy');
    });
    Route::controller(NewsletterController::class)->group(function () {
        Route::get('/newsletters', 'index')->name('admin.newsletter.index');
        Route::post('/store-newsletter', 'store')->name('admin.newsletter.store');
        Route::put('/update-newsletter/{id}', 'update')->name('admin.newsletter.update');
        Route::delete('/destroy-newsletter/{id}', 'destroy')->name('admin.newsletter.destroy');
    });
    Route::controller(FacilityController::class)->group(function () {
        Route::get('/facilities', 'index')->name('admin.facility.index');
        Route::post('/store-facility', 'store')->name('admin.facility.store');
        Route::put('/update-facility/{id}', 'update')->name('admin.facility.update');
        Route::delete('/destroy-facility/{id}', 'destroy')->name('admin.facility.destroy');
    });
    Route::controller(VisaImigrationInstructionController::class)->group(function () {
        Route::get('/visa-instructions', 'index')->name('admin.visaInstruction.index');
        Route::post('/store-visa-instruction', 'store')->name('admin.visaInstruction.store');
        Route::put('/update-visa-instruction/{id}', 'update')->name('admin.visaInstruction.update');
        Route::delete('/destroy-visa-instruction/{id}', 'destroy')->name('admin.visaInstruction.destroy');
    });
    Route::controller(ContactMessageController::class)->group(function () {
        Route::get('/contact-messages', 'index')->name('admin.contact.index');
        Route::delete('/destroy-contact-message/{id}', 'destroy')->name('admin.contact.destroy');
    });
    Route::controller(FreeConsultationController::class)->group(function () {
        Route::get('/free-consultations', 'index')->name('admin.consultation.index');
        Route::delete('/destroy-free-consultation-message/{id}', 'destroy')->name('admin.consultation.destroy');
    });
    Route::controller(CareerController::class)->group(function () {
        Route::get('/careers', 'index')->name('admin.career.index');
        Route::post('/store-career', 'store')->name('admin.career.store');
        Route::put('/update-career/{id}', 'update')->name('admin.career.update');
        Route::delete('/destroy-career/{id}', 'destroy')->name('admin.career.destroy');
    });
    Route::post('/logout', [AdminAuthController::class,'logout'])->name('admin.logout');
});
