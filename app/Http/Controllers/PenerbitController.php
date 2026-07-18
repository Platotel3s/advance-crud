<?php

namespace App\Http\Controllers;

use App\Http\Requests\PenerbitRequest;
use App\Models\Penerbit;
use Illuminate\Support\Facades\Auth;

class PenerbitController extends Controller
{
    public function index() {
        $ambilPenerbit=Penerbit::where('user_id',Auth::id())->paginate(5);
        return view('penerbit.index',compact('ambilPenerbit'));
    }
    public function create() {
        return view('penerbit.create');
    }
    public function store(PenerbitRequest $request){
        Penerbit::create($request->validated());
        return redirect()->route('penerbit.index')->with('success','Berhasil menambah penerbit');
    }
    public function edit(string $id){
        $pilihPenerbit=Penerbit::where('user_id',Auth::id())->findOrFail($id);
        return view('penerbit.edit',compact('pilihPenerbit'));
    }
    public function show(string $id){
        $pilihPenerbit=Penerbit::findOrFail($id);
        return view('penerbit.show',compact('pilihPenerbit'));
    }
    public function update(string $id,PenerbitRequest $request){
        $pilihPenerbit=Penerbit::findOrFail($id);
        $pilihPenerbit->update($request->validated());
        return redirect()->route('penerbit.index')->with('success','Berhasil memperbarui data '.$pilihPenerbit->nama_penertbit);
    }
    public function destroy(string $id){
        $pilihPenerbit=Penerbit::findOrFail($id);
        $pilihPenerbit->delete();
        return redirect()->route('penerbit.index')->with('success','Berhasil menghapus '.$pilihPenerbit->nama_penertbit);
    }
}
