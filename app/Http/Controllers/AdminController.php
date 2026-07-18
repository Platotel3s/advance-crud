<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Models\User;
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
    public function usersList(){
        $users=User::select(
            'id',
            'username',
            'email',
            'role',
            'can_add_book',
            'can_read_book',
            'can_edit_book',
            'can_delete_book'
        )->where('role','=','member')->paginate(5);
        return view('admin.member',compact('users'));
    }
    public function hapusMember(string $id){
        $pilihMember=User::findOrFail($id);
        $pilihMember->delete();
        return redirect()->route('admin.usersList')->with('success','Berhasil menghapus member');
    }
    public function updateAkses(Request $request,string $id){
        $member=User::findOrFail($id);
        $member->update([
            'can_add_book'=>$request->has('can_add_book'),
            'can_edit_book'=>$request->has('can_edit_book'),
            'can_delete_book'=>$request->has('can_delete_book'),
            'can_read_book'=>$request->has('can_read_book')
        ]);
        return redirect()->back()->with('success','Akses user berhasil diperbarui');
    }
}
