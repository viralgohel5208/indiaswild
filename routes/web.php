<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\CityController;

Route::get('/optimize-cache', function() {
    Artisan::call('optimize:clear');    
    return 'Application cache has been cleared';
});
//optimize cache:

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return 'Application cache has been cleared';
});
//Clear config cache:

Route::get('/config-cache', function() {
  Artisan::call('config:cache');
  return 'Config cache has been cleared';
}); 
// Clear view cache:

Route::get('/view-clear', function() {
    Artisan::call('view:clear');
    return 'View cache has been cleared';
});

Route::get('/config-clear', function() {
  Artisan::call('config:clear');
  return 'Config cache has been cleared';
}); 
//Clear config cache:


Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/gallery', [App\Http\Controllers\HomeController::class, 'galleryData'])->name('gallery');
Route::get('/contact-us', [App\Http\Controllers\HomeController::class, 'contactData'])->name('contact-us');
Route::post('/contact-inquiry/store', [App\Http\Controllers\HomeController::class, 'contactInquiryStore'])->name('contact-inquiry.store');
Route::post('/newsletter/store', [App\Http\Controllers\HomeController::class, 'newsletterInquiryStore'])->name('newsletter.store');

Route::get('/schedule', [App\Http\Controllers\HomeController::class, 'scheduleData'])->name('schedule');
Route::get('/schedule/load-more', [App\Http\Controllers\HomeController::class, 'loadMoreSchedule'])->name('schedule.loadMore');
Route::get('/schedule/{slug}', [App\Http\Controllers\HomeController::class, 'scheduleSingleData'])->name('schedule.single');
Route::post('/schedule/register', [App\Http\Controllers\HomeController::class, 'scheduleRegister'])->name('schedule.register');


// Admin Route

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'dashboardPage'])->name('admin.dashboard');

        Route::get('/admin/header', [DashboardController::class, 'headerForm'])->name('admin.header');
        Route::post('/admin/header', [DashboardController::class, 'headerStore'])->name('admin.header.store');

        Route::get('/admin/footer', [DashboardController::class, 'footerForm'])->name('admin.footer');
        Route::post('/admin/footer', [DashboardController::class, 'footerStore'])->name('admin.footer.store');

        Route::get('/admin/home-page-banner', [DashboardController::class, 'homePageBannerForm'])->name('admin.homePageBanner');
        Route::post('/admin/home-page-banner', [DashboardController::class, 'homePageBannerStore'])->name('admin.homePageBanner.store');
        Route::get('/admin/home-page-content', [DashboardController::class, 'homePageContentForm'])->name('admin.homePageContent');
        Route::post('/admin/home-page-content', [DashboardController::class, 'homePageContentStore'])->name('admin.homePageContent.store');

        Route::get('/admin/gallery', [GalleryController::class, 'index'])->name('admin.gallery');
        Route::get('/admin/get-gallery', [GalleryController::class, 'getAjaxData'])->name('admin.get-gallery.data');
        Route::post('/admin/gallery/store', [GalleryController::class, 'store'])->name('admin.gallery.store');
        Route::post('/admin/gallery/delete/{id}', [GalleryController::class, 'destroy'])->name('admin.gallery.delete');

        Route::get('/admin/gallery-page-content', [GalleryController::class, 'galleryPageForm'])->name('admin.gallery-page-content');
        Route::post('/admin/gallery-page-content', [GalleryController::class, 'galleryPageStore'])->name('admin.gallery-page-content.store');

        Route::get('/admin/contact-us', [DashboardController::class, 'indexContact'])->name('admin.contact-us');
        Route::get('/admin/get-contact-us', [DashboardController::class, 'getAjaxDataContact'])->name('admin.get-contact-us.data');
        Route::post('/admin/contact-us/delete/{id}', [DashboardController::class, 'destroyContactData'])->name('admin.contact-us.delete');
        Route::get('/admin/contact-page-content', [DashboardController::class, 'contactPageForm'])->name('admin.contact-page-content');
        Route::post('/admin/contact-page-content', [DashboardController::class, 'contactPageStore'])->name('admin.contact-page-content.store');

        Route::get('/admin/newsletter', [DashboardController::class, 'indexNewsletter'])->name('admin.newsletter');
        Route::get('/admin/get-newsletter', [DashboardController::class, 'getAjaxDataNewsletter'])->name('admin.get-newsletter.data');
        Route::post('/admin/newsletter/delete/{id}', [DashboardController::class, 'destroyNewsletterData'])->name('admin.newsletter.delete');

        Route::get('/admin/schedule', [ScheduleController::class, 'index'])->name('admin.schedule');
        Route::get('/admin/get-schedule', [ScheduleController::class, 'getAjaxData'])->name('admin.get-schedule.data');
        Route::get('/admin/schedule/create', [ScheduleController::class, 'create'])->name('admin.schedule.create');
        Route::post('/admin/schedule/store', [ScheduleController::class, 'store'])->name('admin.schedule.store');
        Route::get('/admin/schedule/edit/{id}', [ScheduleController::class, 'edit'])->name('admin.schedule.edit');
        Route::post('/admin/schedule/update/{id}', [ScheduleController::class, 'update'])->name('admin.schedule.update');
        Route::post('/admin/schedule/view/{id}', [ScheduleController::class, 'view'])->name('admin.schedule.view');
        Route::post('/admin/schedule/delete/{id}', [ScheduleController::class, 'destroy'])->name('admin.schedule.delete');

        Route::get('/admin/schedule-page-content', [ScheduleController::class, 'schedulePageForm'])->name('admin.schedule-page-content');
        Route::post('/admin/schedule-page-content', [ScheduleController::class, 'schedulePageStore'])->name('admin.schedule-page-content.store');

        Route::get('/admin/schedule/register-list', [ScheduleController::class, 'scheduleRegisterList'])->name('admin.schedule.register-list');
        Route::get('/admin/schedule/get-register-list', [ScheduleController::class, 'getScheduleRegister'])->name('admin.schedule.get-register-list');
        Route::post('/admin/schedule/register/delete/{id}', [ScheduleController::class, 'destroyScheduleRegister'])->name('admin.schedule.registerDelete');
        Route::get('/admin/schedule/export-excel', [ScheduleController::class,'exportExcel'])->name('admin.schedule.export-excel');

        Route::get('/admin/city', [CityController::class, 'index'])->name('admin.city');
        Route::get('/admin/get-city', [CityController::class, 'getAjaxData'])->name('admin.get-city.data');
        Route::get('/admin/city/create', [CityController::class, 'create'])->name('admin.city.create');
        Route::post('/admin/city/store', [CityController::class, 'store'])->name('admin.city.store');
        Route::get('/admin/city/edit/{id}', [CityController::class, 'edit'])->name('admin.city.edit');
        Route::post('/admin/city/update/{id}', [CityController::class, 'update'])->name('admin.city.update');
        Route::post('/admin/city/delete/{id}', [CityController::class, 'destroy'])->name('admin.city.delete');

    });

});




// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
