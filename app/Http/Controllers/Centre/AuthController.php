<?php

namespace App\Http\Controllers\Centre;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('centre.login');
    }

    public function login(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // dd($request->all());

        if (Auth::guard('centre')->attempt([
            'name' => $request->username,
            'password' => $request->password
        ])) {
            // ✅ Security: regenerate session
            $request->session()->regenerate();

            // ✅ Redirect instead of returning view
            return redirect()->route('centre.dashboard');
        }

        return back()->with('error', 'Invalid username or password');
    }

    public function dashboard()
    {
        return view('centre.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('centre')->logout();

        // ✅ Destroy session properly
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('centre.login');
    }
}
