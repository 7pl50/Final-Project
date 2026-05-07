<?php

namespace App\Http\Controllers\Auth;

use App\Models\Student;
use App\Models\UniversityRepresentative;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\RegisterStudentRequest;
 use App\Http\Requests\RegisterRepresentativeRequest;

class RegisterController extends Controller
{
public function registerStudent(RegisterStudentRequest $request)
{
    $student = new Student();
    $student->first_name = $request->first_name;
    $student->last_name = $request->last_name;
    $student->email = $request->email;
    $student->password = Hash::make($request->password);

    if ($request->has('interests') && !empty($request->interests)) {
        $student->interests = json_encode($request->interests);
    }

    $student->save();

    Auth::guard('student')->login($student);

    return redirect()->route('index')->with('success', 'تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.');
}
public function registerRepresentative(RegisterRepresentativeRequest $request)
{
    $documentPath = $request->file('university_document')->store('documents', 'public');

    $representative = new UniversityRepresentative();
    $representative->first_name = $request->first_name;
    $representative->last_name = $request->last_name;
    $representative->email = $request->email;
    $representative->password = Hash::make($request->password);
    $representative->document_path = $documentPath;
    $representative->is_active = false;
    $representative->save();

    Auth::guard('representative')->login($representative);

    return redirect()->route('representative.pending')->with('success', 'تم التسجيل بنجاح. حسابك قيد التفعيل.');
}

public function loginRepresentative(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('representative')->attempt($credentials)) {
        $representative = Auth::guard('representative')->user();

        if (!$representative->is_active) {
            Auth::guard('representative')->logout();
            return redirect()->route('representative.pending')->with('message', 'حسابك قيد المراجعة من قبل الإدارة.');
        }

        return redirect()->route('university_form'); 
    }

    return back()->withErrors([
        'email' => 'بيانات الدخول غير صحيحة.',
    ]);
}
    public function pendingPage()
    {
        if (Auth::guard('representative')->check()) {
            $user = Auth::guard('representative')->user();
            if ($user->is_active) {
                return redirect()->route('university_form');
            }
        }
    
        return view('representative.pending');
    }
    
public function showUniversityForm()
{
    if (!Auth::guard('representative')->check()) {
        return redirect()->route('login')->with('message', 'الرجاء تسجيل الدخول أولاً.');
    }

    $user = Auth::guard('representative')->user();

    if (!$user->is_active) {
        Auth::guard('representative')->logout();
        return redirect()->route('representative.pending')->with('message', 'يتم مراجعة حسابك من قبل الإدارة. يرجى الانتظار.');
    }

    if (!$user->university_id) {
        return view('university_form'); 
    }

    return redirect()->route('representative.dashboard')->with('message', 'تم تسجيل الدخول بنجاح.');
}

    
public function storeRepresentative(Request $request)
{
    $data = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:university_representatives,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $data['password'] = bcrypt($data['password']);

    $data['university_id'] = 1; 

    $representative = UniversityRepresentative::create($data);

    return redirect()->route('representative.dashboard')->with('success', 'تم إنشاء حساب ممثل الجامعة بنجاح.');
}


    public function showRegisterForm()
    {
        return view('signup');
    }

    public function showLoginForm()
    {
        return view('login');
    }

    
}