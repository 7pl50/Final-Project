<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminAuthController;
use App\Models\University;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth ;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/topics-listing', function () {
    return view('topics-listing');
})->name('topics-listing');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/1', function () {
    return view('university_form');
})->name('university_form');

Route::get('/map', function () {
    return view('map');
})->name('map');

Route::get('/signup', function () {
    return view('signup');
})->name('signup');

// مسار تسجيل الطالب
Route::post('/register/student', [RegisterController::class, 'registerStudent'])->name('register.student');

// مسار تسجيل ممثل الجامعة
Route::post('/register/representative', [RegisterController::class, 'registerRepresentative'])->name('register.representative');

// مسار تسجيل دخول الطالب
Route::post('login', [LoginController::class, 'login']);

// مسار تسجيل دخول ممثل الجامعة
Route::post('/login/representative', [LoginController::class, 'loginRepresentative'])->name('login.representative');

// صفحة تسجيل الدخول
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');

// صفحة لوحة تحكم ممثل الجامعة
Route::get('/representative/dashboard', function () {
    return view('after_information');
})->name('representative.dashboard');

// مسار حفظ معلومات الجامعة
Route::post('/representative/save-university-info', [UniversityController::class, 'saveUniversityInfo'])->name('representative.saveUniversityInfo');

// عرض صفحة إدخال معلومات الجامعة
Route::get('/representative/save-university-info', function () {
    return view('university_form');
})->name('representative.saveUniversityInfo');

// صفحة النجاح بعد حفظ المعلومات
Route::get('/after_information', function () {
    return view('after_information'); // تأكد من أن هذه هي صفحة النجاح التي أنشأتها
})->name('after_information');


Route::get('/universities', function () {
    $universities = University::all(); // جلب جميع الجامعات
    return view('index', compact('universities'));
});

Route::get('/universities/{id}', function ($id) {
    $university = University::findOrFail($id);
    return view('topics-detail', compact('university'));
})->name('university.show');

Route::get('/universities', [UniversityController::class, 'index'])->name('universities.index');
Route::get('/', [UniversityController::class, 'index'])->name('index');


Route::get('/universities/{university}/edit', [UniversityController::class, 'edit'])->name('university.edit');



Route::post('/universities/save', [UniversityController::class, 'saveUniversityInfo'])->name('university.save');
Route::get('/p', function () {
    return view('profile');
})->name('profile');

Route::get('/university/edit/{id}', [UniversityController::class, 'edit'])->name('university.edit');
Route::put('/university/update/{id}', [UniversityController::class, 'update'])->name('university.update');
//Route::get('/university/{id}', [UniversityController::class, 'show'])->name('topics-detail');


Route::get('/representative/university-info/{id?}', [UniversityController::class, 'showForm'])->name('representative.showForm');
Route::post('/representative/save-university-info', [UniversityController::class, 'saveUniversityInfo'])->name('representative.saveUniversityInfo');
Route::get('/representative/university-form', [UniversityController::class, 'showForm'])->name('representative.showForm');
Route::get('/profile', function () {
    if (auth('student')->check()) {
        $user = auth('student')->user();
        $role = 'student';
    } elseif (auth('representative')->check()) {
        $user = auth('representative')->user();
        $role = 'representative';
    } else {
        return redirect()->route('login'); // أو signup
    }

    return view('profile', compact('user', 'role'));
})->name('profile');


// مسار تسجيل الخروج
Route::post('/logout', function () {
    Auth::guard('student')->logout();  // تسجيل خروج الطالب
    Auth::guard('representative')->logout();  // تسجيل خروج ممثل الجامعة
    return redirect('/');  // إعادة التوجيه إلى الصفحة الرئيسية أو أي صفحة أخرى
})->name('logout');



Route::get('/', function () {
    $universities = University::whereNotNull('latitude')
                              ->whereNotNull('longitude')
                              ->get();
    return view('index', compact('universities'));
})->name('index');

Route::get('/representative/rejected', function () {
    return view('representative.rejected');
})->name('representative.rejected');

Route::get('/representative/check-activation', function () {
    if (Auth::guard('representative')->check()) {
        return response()->json([
            'is_active' => Auth::guard('representative')->user()->is_active,
            'is_rejected' => Auth::guard('representative')->user()->is_rejected,
        ]);
    }

    return response()->json([
        'is_active' => false,
        'is_rejected' => false,
    ]);
})->name('representative.checkActivation');


Route::get('/representative/pending', [RegisterController::class, 'pendingPage'])->name('representative.pending');
Route::get('/university/form', [RegisterController::class, 'showUniversityForm'])->name('university_form');
Route::get('/representative/register', [RegisterController::class, 'showRegisterForm'])->name('representative.register');
Route::get('/representative/login', [RegisterController::class, 'showLoginForm'])->name('representative.login');




Route::post('/admin/activate/{id}', [AdminAuthController::class, 'activate'])->name('admin.activate');
Route::delete('/admin/reject/{id}', [AdminAuthController::class, 'reject'])->name('admin.reject');


Route::get('/loginA', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/loginA', [AdminAuthController::class, 'login']);

Route::get('admin/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
Route::post('admin/activate/{id}', [AdminAuthController::class, 'activate'])->name('admin.activate');


//admin
Route::get('/loginA', function () {
    return view('loginA');
})->name('loginA');
Route::get('/admin_dashboard', function () {
    return view('admin_dashboard');
})->name('admin_dashboard');




// صفحة تفاصيل الجامعة
Route::get('/university/{id}', [SearchController::class, 'show'])->name('universities.show');

// تنفيذ عملية البحث
Route::get('/search', [SearchController::class, 'search'])->name('search');




// هذا المسار يعيد نتائج البحث بشكل JSON بناءً على الكلمة المفتاحية
Route::get('/search-universities', [SearchController::class, 'autocomplete'])->name('search.autocomplete');

// عرض تفاصيل الجامعة
Route::get('/university/{id}', [SearchController::class, 'show'])->name('university.show');



// مسار عرض نافذة البحث المتقدم
Route::get('/advanced-search', function () {
    return view('search.advanced');  // صفحة تحتوي على نافذة البحث المتقدم
})->name('advanced.search.form');

// مسار لمعالجة نتائج البحث المتقدم
Route::get('/advanced-search-results', [SearchController::class, 'advancedSearch'])->name('advanced.search');



Route::get('/university/edit/{id}', [UniversityController::class, 'edit'])->name('university.edit');
Route::put('/university/update/{id}', [UniversityController::class, 'update'])->name('university.update');
Route::get('/university/{id}', [UniversityController::class, 'show'])->name('topics-detail');




Route::post('/notifications/mark-as-read/{id}', function ($id) {
    $notification = auth()->guard('student')->user()->notifications()->find($id);

    if ($notification) {
        $notification->markAsRead();
        return response()->json(['status' => 'read']);
    }
    return response()->json(['status' => 'not found'], 404);
})->middleware('auth:student');

//حذف كلية او تخصص
Route::delete('/universities/{university}', [UniversityController::class, 'destroy'])->name('university.destroy');
Route::delete('faculty/{facultyId}', [UniversityController::class, 'deleteFaculty'])->name('faculty.delete');
Route::delete('/departments/{id}', [UniversityController::class, 'deleteDepartment'])->name('department.delete');
 
//search
Route::get('/search-universities', [SearchController::class, 'autocomplete'])->name('search.autocomplete');
Route::get('/university/{id}', [SearchController::class, 'show'])->name('university.show');
Route::get('/advanced-search-results', [SearchController::class, 'advancedSearch'])->name('advanced.search');
Route::get('/search-university', [SearchController::class, 'searchUniversity'])->name('search.university');
//

//Admin
Route::get('/loginA', [AdminAuthController::class, 'showLoginForm']);
Route::post('/loginA', [AdminAuthController::class, 'login'])->name('loginA'); 
Route::get('admin/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');
Route::post('admin/activate/{id}', [AdminAuthController::class, 'activate'])->name('admin.activate');
Route::delete('/admin/reject/{id}', [AdminAuthController::class, 'reject'])->name('admin.reject');
Route::get('/representative/rejected', function () {
    return view('representative.rejected');
})->name('representative.rejected');
//