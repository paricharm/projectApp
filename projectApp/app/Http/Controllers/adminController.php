<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Psy\CodeCleaner\FunctionContextPass;
use Symfony\Component\CssSelector\Node\FunctionNode;

class adminController extends Controller
{
    public function show()
    {
        if(Auth::check())
        {
            return redirect()->route('dashboard');
        }
        return view('admin.index');
    }
    public function dash()
    {
        return view('admin.dashboard');
    }
    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required',
                'checkbox' => 'required'
            ],
            [
                'email.required' => 'Email is required',
                'email.email' => 'Enter Only Valid Email',
                'password.required' => 'Password is required',
                'checkbox.required' => 'Please check out box!',
            ]
        );

        $email = $request->email;
        $password = $request->password;

        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $request->session()->regenerate();
            return redirect('admin/dashboard', 302);
        }

        return back()->with('error','Invalid credentials');
    }
   

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logout successfully');
    }
}
