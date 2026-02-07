<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BusinesssettingController;


//Route::get('/', function () {

    //return view('welcome');
//});

Route::get('/login',[AuthenticationController::class,'login'])->name('login');
Route::post('/login/submit',[AuthenticationController::class,'loginsubmit'])->name('login.submit');

Route::group(['middleware'=>'auth'],function(){

Route::get('/category',[CategoryController::class,'index'])->name('category');
Route::get('/category/createform',[CategoryController::class,'categoryform'])->name('category.create.form');
Route::post('/category/submit',[CategoryController::class,'categorysubmit'])->name('category.submit');
Route::get('/category/view/{id}',[CategoryController::class,'categoryview'])->name('category.view');


Route::get('/instructor',[InstructorController::class,'instructorindex'])->name('instructor');
Route::get('/instructor/createform',[InstructorController::class,'instructorform'])->name('instructor.create.form');
Route::post('/instructor/submit',[InstructorController::class,'instructorsubmit'])->name('instructor.submit');
Route::get('/instructor/view/{id}',[InstructorController::class,'instructorview'])->name('instructor.view');


Route::get('/course',[CourseController::class,'courseindex'])->name('course');
Route::get('/course/createform',[CourseController::class,'courseform'])->name('course.form');
Route::post('/course/submit',[CourseController::class,'coursesubmit'])->name('course.submit');
Route::get('/course/view/{id}',[CourseController::class,'courseview'])->name('course.view');



Route::get('/student',[StudentController::class,'studentindex'])->name('student');
Route::get('/student/createform',[StudentController::class,'studentform'])->name('student.form');
Route::post('/student/submit',[StudentController::class,'studentsubmit'])->name('student.submit');



Route::get('/enrollment',[EnrollmentController::class,'enrollindex'])->name('enrollment');
Route::get('/enrollment/createform',[EnrollmentController::class,'enrollform'])->name('enrollment.form');
Route::post('/enrollment/submit',[EnrollmentController::class,'enrollsubmit'])->name('enrollment.submit');



Route::get('/payment',[PaymentController::class,'paymentindex'])->name('payment');

Route::get('/report',[ReportController::class,'reportindex'])->name('report');

Route::get('/admin',[AdminController::class,'adminindex'])->name('admin.user');

Route::get('/setting',[BusinesssettingController::class,'settingindex'])->name('business.setting');


});
