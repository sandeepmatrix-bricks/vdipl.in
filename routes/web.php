<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use Illuminate\Http\Request;

use App\Http\Controllers\Backend\HomeBannerDetailsController;
use App\Http\Controllers\Backend\ProjectsController;
use App\Http\Controllers\Backend\PartnersController;
use App\Http\Controllers\Backend\AssociateController;
use App\Http\Controllers\Backend\ServicesController;
use App\Http\Controllers\Backend\HomeServicesController;
use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\LeadershipController;
use App\Http\Controllers\Backend\AssetsController;
use App\Http\Controllers\Backend\ServiceDetailsController;
use App\Http\Controllers\Backend\ServiceChooseController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\CareerIntroController;
use App\Http\Controllers\Backend\JobController;
use App\Http\Controllers\Backend\CSRController;
use App\Http\Controllers\Backend\TermsConditionController;
use App\Http\Controllers\Backend\EnquiryController;
use App\Http\Controllers\Backend\JobApplicationController;
use App\Http\Controllers\Backend\DashboardController;


use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CareersController;

// Route::get('/', function () {
//     return view('frontend.home');
// });
  

// Authentication Routes
Route::get('/login', [LoginController::class, 'login'])->name('admin.login');
// Rate-limited to curb password brute-forcing (5 attempts/min per IP).
Route::post('/login', [LoginController::class, 'authenticate'])->name('admin.authenticate')->middleware('throttle:5,1');
Route::get('/logout', [LoginController::class, 'logout'])->name('admin.logout');

// Admin Routes with Middleware (authentication REQUIRED for everything below)
Route::group(['middleware' => ['auth:web', \App\Http\Middleware\PreventBackHistoryMiddleware::class]], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Change password (logged-in admin only)
    Route::get('/change-password', [LoginController::class, 'change_password'])->name('admin.changepassword');
    Route::post('/update-password', [LoginController::class, 'updatePassword'])->name('admin.updatepassword');

    // ==== Form Submissions (Contact + Service enquiries)
    Route::get('manage-enquiries', [EnquiryController::class, 'index'])->name('manage-enquiries.index');
    Route::get('manage-enquiries/{id}', [EnquiryController::class, 'show'])->name('manage-enquiries.show');
    Route::delete('manage-enquiries/{id}', [EnquiryController::class, 'destroy'])->name('manage-enquiries.destroy');

    // ==== Job Applications
    Route::get('manage-job-applications', [JobApplicationController::class, 'index'])->name('manage-job-applications.index');
    Route::get('manage-job-applications/{id}', [JobApplicationController::class, 'show'])->name('manage-job-applications.show');
    Route::get('manage-job-applications/{id}/resume', [JobApplicationController::class, 'resume'])->name('manage-job-applications.resume');
    Route::delete('manage-job-applications/{id}', [JobApplicationController::class, 'destroy'])->name('manage-job-applications.destroy');

    // ==== Manage Banner Details in Home
    Route::resource('home-banner', HomeBannerDetailsController::class);

// ==== Manage Project Details in Home
Route::resource('manage-projects', ProjectsController::class);

// ==== Manage clientele in Home
Route::resource('manage-clientele', PartnersController::class);

// ==== Manage Associates in Home
Route::resource('manage-associates', AssociateController::class);

// ==== Manage Home Services in Home
Route::resource('manage-home-services', HomeServicesController::class);

// ==== Manage services
Route::resource('manage-services', ServicesController::class);

// ==== Manage About Us
Route::resource('manage-about', AboutController::class);

// ==== Manage Leadership Us
Route::resource('manage-leadership', LeadershipController::class);

// ==== Manage Assets
Route::resource('manage-assets', AssetsController::class);

// ==== Manage Service Intro
Route::resource('manage-service-intro', ServiceDetailsController::class);

// ==== Manage Service Why Choose
Route::resource('manage-service-whychoose', ServiceChooseController::class);

// ==== Manage Projects
Route::resource('projects-details', ProjectController::class);

// ==== Manage Contact
Route::resource('manage-contact', ContactController::class);

// ==== Manage Career Page Details
Route::resource('manage-career-intro', CareerIntroController::class);

// ==== Manage Career Job Details
Route::resource('manage-Job', JobController::class);

// ==== Manage CSR
Route::resource('manage-csr', CSRController::class);

// ==== Manage Terms & Condition
Route::resource('manage-terms-condition', TermsConditionController::class);

}); // end auth:web admin group



// ===================================================================Frontend================================================================

Route::group(['prefix'=> '', 'middleware'=>[\App\Http\Middleware\PreventBackHistoryMiddleware::class]],function(){

    // Route::get('/home', [HomeController::class, 'index'])->name('home.page');
    Route::get('/', [HomeController::class, 'index'])->name('home.page');
    Route::get('/thank-you', [HomeController::class, 'thankyou'])->name('thank.you');
    Route::get('/about-us', [HomeController::class, 'about_us'])->name('about.us');
    Route::get('/our-leadership', [HomeController::class, 'leadership'])->name('our.leadership');
    Route::get('/our-assets', [HomeController::class, 'assets'])->name('our.assets');
    Route::get('/services/{slug}', [HomeController::class, 'service'])->name('services');
    Route::get('/projects', [HomeController::class, 'projects'])->name('projects');
    // Route::get('/test-project', [HomeController::class, 'projects1'])->name('projects');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/careers', [CareersController::class, 'career'])->name('careers');
    // Public form submissions are rate-limited per IP to curb spam/abuse.
    Route::post('/job-apply', [CareersController::class, 'submit'])->name('job.apply')->middleware('throttle:6,1');
    Route::post('/contact-send', [HomeController::class, 'contact_send'])->name('send.contact')->middleware('throttle:6,1');
    Route::post('/service-send', [HomeController::class, 'service_send'])->name('send.service')->middleware('throttle:6,1');
    Route::get('/csr', [HomeController::class, 'csr'])->name('csr.view');
    Route::get('/terms-conditions', [HomeController::class, 'terms_conditions'])->name('terms_conditions.view');
   
});
