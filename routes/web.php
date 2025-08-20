<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentSlotController;
use App\Http\Controllers\Admin\AppointmentController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[Controller::class,'index']);

Route::get('/product-detail/{id}',[Controller::class,'packageDetail']);
Route::get('/course-detail/{id}',[Controller::class,'courseDetail']);
Route::get('/booking', [AppointmentController::class, 'booking'])->name('appointments.booking');
Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments/store', [AppointmentController::class, 'store'])->name('appointments.store');
// Route::get('/appointments/create', [AppointmentSlotController::class, 'create'])->name('appointments.create');
// Route::post('/appointments/store', [AppointmentSlotController::class, 'store'])->name('appointments.store');
// Route::get('/appointments', [AppointmentSlotController::class, 'index'])->name('appointments.index');

Route::get('/appointments-test', function () {
    $services = \App\Models\Service::with(['appointmentSlots' => function($q){
        $q->where('is_booked', 0)->orderBy('slot_date')->orderBy('slot_time');
    }])->get();
    return view('appointment.index', compact('services'));
});

Route::get('/appointment', function () {
    return view('appointment/appointment');
});
Route::get('/contact-us',[Controller::class,'contact']);
Route::any('/buy-now/{id}',[Controller::class,'buyNow']); //
Route::post('/payment-success', [Controller::class, 'handlePaymentSuccess'])->name('payment.success');
Route::any('/response',[Controller::class,'response']);

Route::any('/login',[AuthController::class,'login']);
Route::any('/forgot-password',[AuthController::class,'forgotPassword']);
Route::any('/reset-password/{token}',[AuthController::class,'resetPassword']);
Route::any('/register',[AuthController::class,'register']);
Route::get('/privacy-policy',function(){
    return view('privacy');
});

Route::get('/razorpay-payment', [Controller::class, 'viewPaymentPage']);
Route::post('/razorpay-payment', [Controller::class, 'payment'])->name('razorpay.payment.store');

Route::group(['middleware' => 'authuser'], function () {
    Route::get('/dashboard',[UserController::class ,'dashboard']);
  Route::any('/edit-profile',[UserController::class,'editProfile']);
    Route::any('/change-password',[AuthController::class,'changePassword']);
    Route::any('/logout',[AuthController::class,'logout']);
    Route::get('/purchased-courses',[UserController::class ,'viewCourses']);
    Route::get('/course-playlist/{id}',[UserController::class ,'coursePlaylist']);
});

// 'middleware' => 'authadmin',
Route::group(['prefix'=>'admin'], function () {
    Route::any('/login',[AuthController::class,'adminLogin']);
    // Route::any('/login',[AuthController::class],'adminLogin');
    Route::group(['middleware' => 'authadmin'], function () {
        Route::get('/dashboard',[AdminController::class,'dashboard']);
        Route::get('/courses',[AdminController::class,'ViewCourses']);
        Route::any('/create-course',[AdminController::class,'AddCourse']);
        Route::any('/edit-course',[AdminController::class,'AddCourse']);
         Route::any('/delete-course/{id}',[AdminController::class,'deleteCourse']);
         Route::any('/delete-playlist/{id}',[AdminController::class,'deletePlaylist']);
         Route::any('/delete-user/{id}',[AdminController::class,'deleteUser']);
         Route::get('/videos',[AdminController::class,'viewFrontVideo']);
      	Route::any('/edit-video/{id}',[AdminController::class,'editFrontVideo']);
        Route::get('/users',[AdminController::class,'ViewUsers']);
        Route::get('/view-purchased-courses',[AdminController::class,'ViewPurchasedCourses']);
        Route::any('/change-password',[AuthController::class,'adminChangePassword']);
        Route::get('/view-playlist/{id}',[AdminController::class,'ViewCoursePlaylist']);
        Route::any('/add-playlist/{id}',[AdminController::class,'AddCourseVideo']);
        Route::any('/edit-playlist/{id}',[AdminController::class,'AddCourseVideo']);
        Route::any('/logout',[AuthController::class,'adminLogout']);
        Route::get('/faqs',[AdminController::class,'ViewFaqs']);
        Route::any('/create-faq',[AdminController::class,'AddFaq']);
        Route::any('/edit-faq',[AdminController::class,'AddFaq']);
        Route::any('/delete-faq/{id}',[AdminController::class,'deleteFaq']);
    });
});