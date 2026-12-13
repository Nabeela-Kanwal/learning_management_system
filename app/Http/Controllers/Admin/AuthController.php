<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('POST')) {
            $user = User::where('email', $request->email)
                ->where('role', 'admin')
                ->first();

            if (! $user || $user->status == 0) {
                return back()->with('error', 'Login Failure');
            }

            $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
            $credentials['role'] = 'admin';
            $credentials['status'] = '1';
            if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                return redirect()->route('admin.dashboard');
            }

            return back()->with('error', 'Login Failure');
        } else {
            if (auth()->guard('admin')->check()) {
                if (auth()->guard('admin')->user()->role == 'admin') {
                    return redirect()->route('admin.dashboard');
                } else {
                    return view('admin.login')->with('error', 'You are not logged in as Admin');
                }
            }

            return view('admin.login');
        }
    }

    public function logout()
    {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->role === 'admin') {
            Auth::guard('admin')->logout();

            return redirect()->route('admin.login');
        }
    }
}
