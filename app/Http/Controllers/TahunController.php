<?php

namespace App\Http\Controllers;

use App\Http\Requests\TahunRequest;
use App\Models\Tahun;
use Illuminate\Support\Facades\Auth;

class TahunController extends Controller
{
    public function index(){
        $ambilTahun=Tahun::where('user_id',Auth::id())->paginate(5);
        return view('year.index',compact('ambilTahun'));
    }
    public function create(){
        return view('year.create');
    }
    public function store(TahunRequest $request) {
        Tahun::create($request->validated());
        return redirect()->route('year.index')->with('success','Berhasil menambahkan data tahun');
    }
    public function show(string $id) {
        $pilihTahun=Tahun::findOrFail($id);
        return view('year.show',compact('pilihTahun'));
    }
    public function edit(string $id) {
        $pilihTahun=Tahun::findOrFail($id);
        return view('year.edit',compact('pilihTahun'));
    }
    public function update(string $id,TahunRequest $request) {
        $pilihTahun=Tahun::findOrFail($id);
        $pilihTahun->update($request->validated());
        return redirect()->route('year.index')->with('success','Berhasil memperbarui tahun');
    }
    public function destroy(string $id) {
        $pilihTahun=Tahun::findOrFail($id);
        $pilihTahun->delete();
        return redirect()->route('year.index')->with('success','Berhasil menghapus tahun');
    }
}
