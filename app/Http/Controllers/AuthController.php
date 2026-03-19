<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class AuthController extends Controller
{
    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name'      => 'required',
            'email'     => 'required|unique:users',
            'password'  => 'required|confirmed',
        ]);

        //Create new user
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => $request->password,
            'role'      => 'customer'               //Tai khoan admin se phai sua trong DB
        ]);
        
        Auth::login($user);

        return redirect('/');
    }

    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email'     => $request->email,
            'password'  => $request->password,
        ];

        if (Auth::attempt($credentials, $request->remember)) {
            // Đúng → đăng nhập thành công
            $request->session()->regenerate();
            return redirect('/');
        }

        // Sai → quay lại form
        return back()->withErrors([
            'email' => 'Email or password is wrong',
        ]);
    }


    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }


}
