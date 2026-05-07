<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BrochureController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\levelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\HomesController;
use App\Http\Controllers\User\FormController;
use App\Http\Controllers\User\KesehatanController;
use App\Http\Controllers\StudentCandidateController;
use App\Http\Controllers\AdmissionController;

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
//landing page
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/admission', [HomeController::class, 'admission'])->name('admission');
Route::get('/requirements', [HomeController::class, 'requirements'])->name('requirements');
Route::get('/schedule-registration', [HomeController::class, 'scheduleRegistration'])->name('schedule.registration');
Route::get('/requirements', [HomeController::class, 'requirement'])->name('requirements');
Route::get('/contact-us', [HomeController::class, 'contactUs'])->name('contact.us');


Route::get('/locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'id'])) {
        session(['locale' => $lang]);
    }
    return redirect()->back(); // kembali ke halaman sebelumnya
});

// Route untuk halaman login
Route::get('/login', [UserController::class, 'auth'])->name('login');
Route::get('/login/student', [UserController::class, 'auth'])->name('login.student');
    
Route::post('/login', [UserController::class, 'login'])->name('login.post');
Route::post('/login/student', [UserController::class, 'login_student'])->name('login.student.post');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
// Route untuk halaman register
Route::get('/register', [UserController::class, 'register'])->name('register');
Route::post('/register', [UserController::class, 'store'])->name('register.post');

// Route untuk halaman dashboard
Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard')->middleware('auth');


// Route untuk halaman setting
Route::get('/settings',[SystemController::class, 'index'])->name('settings')->middleware('auth');
Route::post('/settings/update',[SystemController::class, 'update'])->name('settings.update')->middleware('auth');
Route::get('/settings/data',[SystemController::class, 'data'])->name('settings.data')->middleware('auth');
Route::post('/settings/upload',[SystemController::class, 'upload'])->name('settings.logo')->middleware('auth');

// Route untuk halaman branch
Route::get('/branch', [BranchController::class, 'index'])->name('branch')->middleware('auth');
Route::post('/branch', [BranchController::class, 'store'])->name('branch.store')->middleware('auth');
Route::get('/branch/data', [BranchController::class, 'data'])->name('branch.data')->middleware('auth');
Route::get('/branch/edit/{id}', [BranchController::class, 'edit'])->name('branch.edit')->middleware('auth');
Route::post('/branch/update/{id}', [BranchController::class, 'update'])->name('branch.update')->middleware('auth');
Route::post('/branch/delete/{id}', [BranchController::class, 'destroy'])->name('branch.delete')->middleware('auth');

Route::get('/token', function () {
    return csrf_token();
})->name('token');

// Route::post('/admin', [UserController::class, 'store'])->name('admin');

// Route untuk halaman brosur
Route::get('/brochure', [BrochureController::class, 'index'])->name('brochure')->middleware('auth');
Route::post('/brochure', [BrochureController::class, 'store'])->name('brochure.store')->middleware('auth');
Route::get('/brochure/data', [BrochureController::class, 'data'])->name('brochure.data')->middleware('auth');
Route::get('/brochure/edit/{id}', [BrochureController::class, 'edit'])->name('brochure.edit')->middleware('auth');
Route::post('/brochure/update/{id}', [BrochureController::class, 'update'])->name('brochure.update')->middleware('auth');
Route::post('/brochure/delete/{id}', [BrochureController::class, 'destroy'])->name('brochure.delete')->middleware('auth');

// Route untuk halaman role
Route::get('/role', [RoleController::class, 'index'])->name('role')->middleware('auth');
Route::post('/role', [RoleController::class, 'store'])->name('role.store')->middleware('auth');
Route::get('/role/data', [RoleController::class, 'data'])->name('role.data')->middleware('auth');
Route::get('/role/edit/{id}', [RoleController::class, 'edit'])->name('role.edit')->middleware('auth');
Route::post('/role/update/{id}', [RoleController::class, 'update'])->name('role.update')->middleware('auth');
Route::post('/role/delete/{id}', [RoleController::class, 'destroy'])->name('role.delete')->middleware('auth');

// Route untuk halaman admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin')->middleware('auth');
Route::post('/admin', [AdminController::class, 'store'])->name('admin.store')->middleware('auth');
Route::get('/admin/data', [AdminController::class, 'data'])->name('admin.data')->middleware('auth');
Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit')->middleware('auth');
Route::post('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update')->middleware('auth');
Route::post('/admin/delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete')->middleware('auth');
Route::post('/admin/reset/{id}', [AdminController::class, 'resetPassword'])->name('admin.reset');

// Route untuk halaman School Year
Route::get('/schoolyear', [SchoolYearController::class, 'index'])->name('schoolyear')->middleware('auth');
Route::post('/schoolyear', [SchoolYearController::class, 'store'])->name('schoolyear.store')->middleware('auth');
Route::get('/schoolyear/data', [SchoolYearController::class, 'data'])->name('schoolyear.data')->middleware('auth');
Route::get('/schoolyear/edit/{id}', [SchoolYearController::class, 'edit'])->name('schoolyear.edit')->middleware('auth');
Route::post('/schoolyear/update/{id}', [SchoolYearController::class, 'update'])->name('schoolyear.update')->middleware('auth');
Route::post('/schoolyear/delete/{id}', [SchoolYearController::class, 'destroy'])->name('schoolyear.delete')->middleware('auth');

// Route untuk halaman user
Route::get('/user', [UserController::class, 'index'])->name('user')->middleware('auth');
Route::post('/user', [UserController::class, 'store'])->name('user.store')->middleware('auth');
Route::get('/user/data', [UserController::class, 'data'])->name('user.data')->middleware('auth');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit')->middleware('auth');
Route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update')->middleware('auth');
Route::post('/user/delete/{id}', [UserController::class, 'destroy'])->name('user.delete')->middleware('auth');
Route::post('/user/reset/{id}', [UserController::class, 'resetPassword'])->name('user.reset')->middleware('auth');

// Route untuk halaman level
Route::get('/level', [levelController::class, 'index'])->name('level')->middleware('auth');
Route::post('/level', [levelController::class, 'store'])->name('level.store')->middleware('auth');
Route::get('/level/data', [levelController::class, 'data'])->name('level.data')->middleware('auth');
Route::get('/level/edit/{id}', [levelController::class, 'edit'])->name('level.edit')->middleware('auth');
Route::post('/level/update/{id}', [levelController::class, 'update'])->name('level.update')->middleware('auth');
Route::post('/level/delete/{id}', [levelController::class, 'destroy'])->name('level.delete')->middleware('auth');



// Route untuk halaman student
Route::get('/student', [HomesController::class, 'index'])->name('user.home');
Route::get('/student/form', [FormController::class, 'index'])->name('user.form');
Route::get('/student/form/data', [FormController::class, 'show'])->name('user.form.data');
Route::post('/student/form/update', [FormController::class, 'update'])->name('user.form.update');
Route::get('/student/form/show', [FormController::class, 'tampil'])->name('user.form.show');

//Route untuk halaman kesehatan
Route::get('/student/health', [KesehatanController::class, 'index'])->name('user.health');
Route::get('/student/health/form', [KesehatanController::class, 'show'])->name('user.health.form');
Route::post('/student/health/update', [KesehatanController::class, 'update'])->name('user.health.update');
Route::get('/student/health/data', [KesehatanController::class, 'tampil'])->name('user.health.data');

// Route untuk halaman new student candidate
Route::get('/student_candidate', [StudentCandidateController::class, 'index'])->name('student.candidate')->middleware('auth');
Route::get('/student_candidate/data', [StudentCandidateController::class, 'data'])->name('student.candidate.data');

// Route untuk halaman Admission
Route::get('/admission_flow', [AdmissionController::class, 'index'])->name('admission.flow')->middleware('auth');
Route::get('/admission_flow/data', [AdmissionController::class, 'data'])->name('admission.data');


//PDF
Route::get('/formulir/{id}', [AdmissionController::class, 'viewPdf'])->name('admission.pdf');
Route::get('/pengantar/{id}', [AdmissionController::class, 'viewPengantar'])->name('admission.pengantar');
Route::get('/pernyataan/{id}', [AdmissionController::class, 'viewPernyataan'])->name('admission.pernyataan');
Route::get('/kesehatan/{id}', [AdmissionController::class, 'viewKesehatan'])->name('admission.kesehatan');

// ======= Admin =======
Route::get('/admin/dashboard', [DashboardController::class, 'indexadmin'])->name('admin.dashboard');
Route::get('/admin/student', [StudentCandidateController::class, 'indexadmin'])->name('admin.student');
Route::get('/admin/student/data', [StudentCandidateController::class, 'data2'])->name('admin.studentdata');


// Route untuk send email
Route::get('/send-email', [AdminController::class, 'sendTestEmail'])->name('send.email')->middleware('auth');
Route::post('/admin/send-email', [AdminController::class, 'sendEmailAdmin'])->name('admin.send.email')->middleware('auth');
