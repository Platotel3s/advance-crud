<?php

namespace App\Http\Controllers;

use App\Http\Requests\BukuRequest;
use App\Models\Author;
use App\Models\Buku;
use App\Models\Penerbit;
use App\Models\Tahun;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    public function index(){
        $books=Buku::with(['penulis','penerbit','tahun'])->where('user_id',Auth::id())->paginate(5);
        return view('book.index',compact('books'));
    }
    public function create(){
        $penulis=Author::where('user_id',Auth::id())->get();
        $penerbit=Penerbit::where('user_id',Auth::id())->get();
        $tahun=Tahun::where('user_id',Auth::id())->get();
        return view('book.create',compact(['penulis','penerbit','tahun']));
    }
    public function store(BukuRequest $request){
        $tambahBuku=$request->validated();
        $ygLogin['user_id']=Auth::id();
        $buku=Buku::create($tambahBuku);
        $buku->penulis()->attach($request->author_id);
        return redirect()->route('book.index')->with('success','Berhasil menambah buku baru');
    }
    public function edit(string $id){
        $pilihBuku=Buku::where('user_id',Auth::id())->findOrFail($id);
        $penulis=Author::where('user_id',Auth::id())->get();
        $penerbit=Penerbit::where('user_id',Auth::id())->get();
        $tahun=Tahun::where('user_id',Auth::id())->get();
        return view('book.edit',compact(['pilihBuku','penulis','penerbit','tahun']));
    }
    public function update(BukuRequest $request,string $id){
        $updateBuku=$request->validated();
        $pilihBuku=Buku::where('user_id',Auth::id())->findOrFail($id);
        $pilihBuku->update($updateBuku);
        $pilihBuku->penulis()->sync($request->author_id);
        return redirect()->route('book.index');
    }
    public function destroy(string $id){
        $pilihBuku=Buku::where('user_id',Auth::id())->findOrFail($id);
        $pilihBuku->delete();
        return redirect()->route('book.index');
    }
}
