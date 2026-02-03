<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

    
        $hour = Carbon::now('Asia/Riyadh')->format('H');
        $year = Carbon::now('Asia/Riyadh')->format('Y');

        $correctPassword = $hour . ':00-' . $year;

        if ($request->password === $correctPassword) {
            return back()->with('success', '✅ كلمة المرور صحيحة، تم تسجيل الدخول');
        } else {
            return back()->with('error', '❌ كلمة المرور خاطئة');
        }
    }
}
