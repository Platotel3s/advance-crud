<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard');
    }
    public function daftarAdmin(AdminRequest $request) {
        $request->validated();
        return redirect()->route('admin.dashboard');
    }
}
