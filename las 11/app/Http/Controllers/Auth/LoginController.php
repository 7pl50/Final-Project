<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\UniversityRepresentative;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('login'); 
    }

public function login(LoginRequest $request)
{
    // المحاولة كطالب
    $student = Student::where('email', $request->email)->first();
    if ($student && Hash::check($request->password, $student->password)) {
        Auth::guard('student')->login($student);

        session([
            'user_id' => $student->id,
            'role' => 'student',
        ]);

        return redirect()->route('index');
    }

    // المحاولة كممثل جامعة
    $representative = UniversityRepresentative::where('email', $request->email)->first();
    if ($representative && Hash::check($request->password, $representative->password)) {
        Auth::guard('representative')->login($representative);

        session([
            'user_id' => $representative->id,
            'role' => 'representative',
        ]);

        return redirect()->route('index');
    }

    // في حال الفشل
    return back()->withErrors([
        'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
    ]);
}
}