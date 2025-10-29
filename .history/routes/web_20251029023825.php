<?php

use App\Http\Controllers\AppointmentController;
use App\Models\ServiceCategory;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ServiceTagController;
use App\Http\Controllers\ServiceController;




//Home if not authenticated
Route::get('/',function() {
    $categories = ServiceCategory::all();
    $services = Service::all();

    return view('public.index',compact('categories','services'));});
Route::get('contact-us', function () { return view('public.contact'); });
Route::post('enquiry', [EnquiryController::class, 'send']);
Route::get('service',[ServiceController::class ,'indexPublic'])->name('public.service.index');
Route::get('service/{service:id}',[ServiceController::class,'showPublic']);
Route::get('category',[ServiceCategoryController::class,'indexPublic']);
Route::get('category/{servicecategory:id}',[ServiceCategoryController::class,'showPublic']);





//Google authentication
Route::get('login/{provider}', [SocialController::class, 'redirect']);
Route::get('login/twitter/callback', [SocialController::class, 'TwitterCallback']);
Route::get('login/{provider}/callback', [SocialController::class, 'Callback']);

//Customer authentication
Route::get('/login', function(){return view('components.public.login');})->name('login');
Route::get('/register', function() {return view('components.public.register');})->name('register');
Route::get('/forgot-password', function() {return view('components.public.forgot-password');});
Route::post('login', [AuthController::class, 'create'])->middleware('guest');
Route::post('register', [UserController::class, 'store'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'destroy']);
//send email and create reset token
Route::post('forgot-password', [AuthController::class, 'reset'])->middleware('guest');
//click reset button in email and redirect to reset pass view
Route::get('reset-password/{token}', [AuthController::class, 'reset'])->middleware('guest');
//Change password
Route::post('reset-password/{token}', [AuthController::class, 'update'])->middleware('guest');


//Admin & Staff authentication
Route::get('admin', [AuthController::class, 'index'])->middleware('guest');
Route::get('staff', [AuthController::class, 'index'])->middleware('guest');
Route::post('admin/login', [AuthController::class, 'create'])->middleware('throttle:5,1');
Route::post('staff/login', [AuthController::class, 'create'])->middleware('throttle:5,1');

//customer-only page
Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('profile', [UserController::class, 'index']);
    Route::patch('profile', [UserController::class, 'update']);

    // Appointments
    Route::get('/appointment', [AppointmentController::class, 'index'])->name('appointment.index');
    Route::get('appointment/{service}' , [AppointmentController::class ,'create'])->name('public.appoinment.create');
    Route::get('/get-appointment-details', [AppointmentController::class, 'getAppointmentDetails']);
    Route::get('/get-appointment-timeslots', [AppointmentController::class, 'getAppointmentTimeslots']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::post('/appointment/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointment.cancel');
    Route::get('/appointment/{appointment}/pay', [AppointmentController::class, 'processPayment'])->name('appointment.pay');
    Route::any('/appointment/{appointment}/callback', [AppointmentController::class, 'paymentCallback'])->name('appointment.callback');

    //test

});

//admin-only page
Route::middleware(['role:superadmin,admin'])->group(function () {
    Route::get('admin/dashboard', function(){return view('admin.index');})->name('dashboard');
    Route::get('admin/logout', [AuthController::class, 'destroy']);

        // Profile
        Route::get('admin/profile', [Admincontroller::class, 'show'])->name('profile');
        Route::get('admin/profile/edit', [Admincontroller::class, 'editProfile'])->name('profile.edit');
        Route::patch('admin/profile/edit', [Admincontroller::class, 'updateProfile'])->name('profile.update');
        Route::get('admin/profile/password', [Admincontroller::class, 'edit'])->name('password');
        Route::patch('admin/profile/password', [Admincontroller::class, 'update']);

        // CRUD Customer
        Route::get('admin/customer', [UserController::class, 'index'])->name('customer');
        Route::get('admin/customer/create', [UserController::class, 'create'])->name('customer.create');
        Route::post('admin/customer/create', [UserController::class, 'adminStore']);
        Route::get('admin/customer/view/{user:id}', [UserController::class, 'show'])->name('customer.view');
        Route::get('admin/customer/edit/{user:id}', [UserController::class, 'edit'])->name('customer.edit');
        Route::patch('admin/customer/edit/{user:id}', [UserController::class, 'adminUpdate']);
        Route::delete('admin/customer/{user:id}', [UserController::class, 'destroy']);
        Route::get('admin/customer/login/{user:id}', [UserController::class, 'login']);

        // CRUD Administrator
        Route::get('admin/administrator', [Admincontroller::class, 'index'])->name('administrator');
        Route::get('admin/administrator/register', [Admincontroller::class, 'create'])->name('administrator.register');
        Route::post('admin/administrator/register', [Admincontroller::class, 'store']);
        Route::get('admin/administrator/edit/{admin:id}', [Admincontroller::class, 'edit'])->name('administrator.edit');
        Route::patch('admin/administrator/edit/{admin:id}', [Admincontroller::class, 'update']);
        Route::delete('admin/administrator/{admin:id}', [Admincontroller::class, 'destroy']);
        //tak guna
        Route::get('admin/administrator/view/{admin:id}', [Admincontroller::class, 'show'])->name('administrator.view');

        // CRUD Staff
        Route::get('admin/staff', [staffController::class, 'index'])->name('staff');
        Route::get('admin/staff/register', [staffController::class, 'create'])->name('staff.register');
        Route::get('admin/staff/view/{staff:id}', [staffController::class, 'show'])->name('staff.view');
        Route::get('admin/staff/edit/{staff:id}', [staffController::class, 'edit'])->name('staff.edit');
        Route::post('admin/staff/register', [staffController::class, 'store']);
        Route::patch('admin/staff/edit/{staff:id}', [staffController::class, 'update']);
        Route::delete('admin/staff/{staff:id}', [staffController::class, 'destroy']);

        //CRUD Service
        Route::get('admin/service', [ServiceController::class, 'index'])->name('service');
        Route::get('admin/service/add', [ServiceController::class, 'create'])->name('service.create');
        Route::post('admin/service/add', [ServiceController::class, 'store']);
        Route::get('admin/service/edit/{service:id}', [ServiceController::class, 'edit'])->name('service.edit');
        Route::patch('admin/service/edit/{service:id}', [ServiceController::class, 'update']);
        Route::delete('admin/service/{service:id}', [ServiceController::class, 'destroy']);

        //CRUD Service-category
        Route::get('admin/service-category', [ServiceCategoryController::class, 'index'])->name('service-category');
        Route::get('admin/service-category/add', [ServiceCategoryController::class, 'create'])->name('service-category.create');
        Route::post('admin/service-category/add', [ServiceCategoryController::class, 'store']);
        Route::get('admin/service-category/edit/{servicecategory:id}', [ServiceCategoryController::class, 'edit'])->name('service-category.edit');
        Route::patch('admin/service-category/edit/{servicecategory:id}', [ServiceCategoryController::class, 'update']);
        Route::delete('admin/service-category/{servicecategory:id}', [ServiceCategoryController::class, 'destroy']);

        //CRUD Service-tag
        Route::get('admin/service-tag', [ServiceTagController::class, 'index'])->name('service-tag');
        Route::get('admin/service-tag/add', [ServiceTagController::class, 'create'])->name('service-tag.create');
        Route::post('admin/service-tag/add', [ServiceTagController::class, 'store']);
        Route::get('admin/service-tag/edit/{servicetag:id}', [ServiceTagController::class, 'edit'])->name('service-tag.edit');
        Route::patch('admin/service-tag/edit/{servicetag:id}', [ServiceTagController::class, 'update']);
        Route::delete('admin/service-tag/{servicetag:id}', [ServiceTagController::class, 'destroy']);

        // Appointments/Bookings
        Route::get('admin/appointments', [AppointmentController::class, 'adminIndex'])->name('admin.appointments');
        Route::patch('admin/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('admin.appointments.updateStatus');
        Route::post('admin/appointments/{appointment}/process-payment', [AppointmentController::class, 'adminProcessPayment'])->name('admin.appointments.processPayment');

});

//staff-only page
Route::middleware(['role:staff'])->group(function () {
    Route::get('staff/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('staff/logout', [AuthController::class, 'destroy']);

     // Profile
     Route::get('staff/profile', [Admincontroller::class, 'show'])->name('profile');
     Route::get('staff/profile/edit', [Admincontroller::class, 'editProfile'])->name('profile.edit');
     Route::patch('staff/profile/edit', [Admincontroller::class, 'updateProfile'])->name('profile.update');
     Route::get('staff/profile/password', [Admincontroller::class, 'edit'])->name('password');
     Route::patch('staff/profile/password', [Admincontroller::class, 'update']);

      // CRUD Customer
      Route::get('staff/customer', [UserController::class, 'index'])->name('customer');
      Route::get('staff/customer/view/{user:id}', [UserController::class, 'show'])->name('customer.view');
      Route::get('staff/customer/login/{user:id}', [UserController::class, 'login']);

      // Appointments/Bookings
      Route::get('staff/appointments', [AppointmentController::class, 'adminIndex'])->name('staff.appointments');
      Route::patch('staff/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('staff.appointments.updateStatus');
      Route::post('staff/appointments/{appointment}/process-payment', [AppointmentController::class, 'adminProcessPayment'])->name('staff.appointments.processPayment');
});

//test
// Route::get('/test', function(){ return view('public.profile', [
//     'user' => Auth::user()
// ]);});

Route::get('/forbidden', function () {
    abort(403, 'Access Denied');
});
