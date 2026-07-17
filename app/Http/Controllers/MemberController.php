<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function register(){
        return view('auth.register');
    }
    public function login(){
        return view('auth.login');
    }
    public function daftar(RegisterRequest $request){
        $user=User::create($request->validated());
        Auth::login($user);
        return redirect()->route('book.index')->with('success','Berhasil membuat akun');
    }
    public function masuk(LoginRequest $request) {
        $kredensial=$request->validated();
        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            if (Auth::user()->role==='admin') {
                return redirect()->route('admin.dashboard');
            }elseif(Auth::user()->role==='member'){
                return redirect()->route('book.index');
            }
        }
        return back()->with('error','Email atau password salah');
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
