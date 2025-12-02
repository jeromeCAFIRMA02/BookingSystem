<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentSlotController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ClientRegisterController;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\ClientTableController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminAccountController;

Route::get('/adminAccount', [AdminAccountController::class, 'show'])->name('adminAccount');
Route::post('/adminAccount/update', [AdminAccountController::class, 'update'])->name('adminAccount.update');



// OLD ROUTE
Route::post('/login/custom', [AuthController::class, 'customLogin'])->name('login.custom');
// NEW ✅


// USER LOGIN
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ADMIN LOGIN
Route::get('/admin/login', [CustomLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [CustomLoginController::class, 'login']);
Route::post('/admin/logout', [CustomLoginController::class, 'logout'])->name('admin.logout');
Route::post('/admin/login', [CustomLoginController::class, 'login'])->name('admin.login');
Route::view('/admindashboard', 'admindashboard')->name('admindashboard.page');


// Admin dashboards
Route::view('/superadministrator', 'superadministrator')->name('superadmin.page');
Route::view('/administrator', 'administrator')->name('admin.page');



Route::post('/custom-logout', function () {
    session()->forget('showAppointmentButton');
    Auth::logout(); // Optional: only if you use Laravel Auth
    return redirect('/welcome');
})->name('custom.logout');
Route::put('/edit-slot/{id}', [AppointmentSlotController::class, 'update']);
Route::delete('/delete-slot/{id}', [AppointmentSlotController::class, 'destroyById']);


// Pages
Route::view('/welcome', 'welcome')->name('welcome');
Route::view('/about', 'about')->name('about');
Route::view('/testemonial', 'testimonial')->name('testemonial');
Route::view('/contact', 'contact')->name('contact');
Route::view('/appointment1', 'appointment1')->name('appointment1');
Route::view('/getsched', 'getsched')->name('getsched');
Route::view('/Terms', 'Terms')->name('Terms');
Route::post('/appointments/{id}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');

Route::get('/test-insert', function () {
    return \App\Models\AppointmentSlot::create([
        'date' => '2025-06-30',
        'time' => '1-3 pm'
    ]);
});
Route::view('/administrator', 'administrator')->name('admin.page'); // ✅ Only this one

Route::get('/clientstbl', [ClientTableController::class, 'index'])->name('clientstbl');
Route::view('/adminAcceptedRequest', 'adminAcceptedRequest')->name('adminAcceptedRequest');
Route::view('/adminDeniedRequest', 'adminDeniedRequest')->name('adminDeniedRequest');
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');
// TERMS

Route::post('/terms/accept', [TermsController::class, 'accept'])->name('terms.accept');

// Appointments & Messages
// Appointment Slot Routes
Route::get('/appointment-slots', [AppointmentSlotController::class, 'index']);
Route::post('/store-availability', [AppointmentSlotController::class, 'store']);
Route::delete('/delete-availability', [AppointmentSlotController::class, 'deleteAvailability']);
Route::put('/edit-slot/{id}', [AppointmentSlotController::class, 'update']);
Route::delete('/delete-slot/{id}', [AppointmentSlotController::class, 'destroyById']);

Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');
Route::post('/submit-message', [MessageController::class, 'store'])->name('message.store');
Route::post('/submit-review', [ReviewController::class, 'store'])->name('review.store');
// Step 1: Form submission from appointment1.blade.php
Route::post('/appointment/step1', [AppointmentController::class, 'storeStep1'])->name('appointment.storeStep1');

// Step 3: Final data + ID submission
Route::post('/finalize', [AppointmentController::class, 'finalizeAppointment'])->name('appointment.submit');



// Registration
Route::get('/register', [ClientRegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [ClientRegisterController::class, 'register'])->name('register');




// Default route
Route::get('/', function () {
    return view('welcome');
});
//Calendar schedule
Route::get('/available-times/{date}', [AppointmentSlotController::class, 'getAvailableTimes']);
Route::post('/book-slot', [AppointmentSlotController::class, 'bookSlot']);


//finalize appointment page
Route::post('/finalize', [AppointmentController::class, 'finalizeAppointment'])->name('appointment.submit');
Route::get('/FinalizeAppointment', [AppointmentController::class, 'showFinalizePage'])->name('appointment.finalizePage');

//back btn and undoing the slected time
Route::post('/unbook-slot', [AppointmentSlotController::class, 'unbookSlot']);

Route::post('/submit-appointment', [AppointmentController::class, 'finalizeAppointment'])->name('appointment.submit');
Route::view('/welcome', 'welcome')->name('welcome');

//client table see info
Route::get('/clientstbl', [ClientTableController::class, 'index'])->name('clientstbl');

//show approved appointment 
Route::get('/adminAcceptedRequest', [AppointmentController::class, 'showApprovedAppointments']);

//deniying appointment
Route::put('/appointments/deny/{id}', [AppointmentController::class, 'denyAppointment']);

//denied table btn
Route::delete('/appointments/delete/{id}', [AppointmentController::class, 'delete']);
Route::put('/appointments/reaccept/{id}', [AppointmentController::class, 'reaccept']);

Route::get('/adminDeniedRequest', [AppointmentController::class, 'showDenied']);
//aprove an appointment reaquest
Route::patch('/appointments/approve/{id}', [AppointmentController::class, 'approve'])->name('appointments.approve');

//view info clienttbl
Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
Route::post('/appointments/update/{id}', [AppointmentController::class, 'update'])->name('appointments.update');

Route::post('/appointments/store', [AppointmentController::class, 'finalizeAppointment'])->name('appointment.submit');
Route::get('/clientstbl', [ClientTableController::class, 'index'])->name('clientstbl');
Route::post('/appointments/new-store', [AppointmentController::class, 'newStore'])->name('appointments.newStore');
Route::get('/adminAccount', [AccountController::class, 'showProfile'])->name('adminAccount');

