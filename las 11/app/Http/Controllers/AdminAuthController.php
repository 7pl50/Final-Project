<?php

namespace App\Http\Controllers;
   use App\Http\Requests\AdminLoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\UniversityRepresentative;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('loginA');
    }

public function login(AdminLoginRequest $request)
{
   $admin = Admin::where('email', $request->email)->first();

    if (!$admin->is_active) {
        return back()->withErrors([
            'email' => 'هذا الحساب غير مفعل حالياً.'
        ])->withInput();
    }

    if (!\Hash::check($request->password, $admin->password)) {
        return back()->withErrors([
            'password' => 'كلمة المرور غير صحيحة.'
        ])->withInput();
    }

    session(['admin_logged_in' => true]);
    return redirect()->route('admin.dashboard');
}


    public function dashboard()
    {
        $representatives = UniversityRepresentative::where('is_active', false)
                            ->where('is_rejected', false)
                            ->get();

        return view('admin_dashboard', compact('representatives'));
    }

    public function activate($id)
    {
        $rep = UniversityRepresentative::findOrFail($id);
        $rep->is_active = true;
        $rep->save();

        return back()->with('success', 'تم تفعيل الممثل بنجاح.');
    }

    public function reject($id)
    {
        $rep = UniversityRepresentative::findOrFail($id);
        $rep->is_rejected = true;
        $rep->save();
    
        return back()->with('success', 'تم رفض (إلغاء) الممثل بنجاح.');
    }
}
