<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    public function index(){
        $authors=Author::where('user_id',Auth::id())->paginate(5);
        return view('author.index',compact('authors'));
    }
    public function create(){
        return view('author.create');
    }
    public function store(AuthorRequest $request){
        Author::create($request->validated());
        return redirect()->route('author.index')->with('success','Berhasil menambah daftar penulis');
    }
    public function edit(string $id){
        $pilihAuthor=Author::find($id);
        return view('author.edit',compact('pilihAuthor'));
    }
    public function update(string $id,AuthorRequest $request){
        $pilihAuthor=Author::find($id);
        $pilihAuthor->update($request->validated());
        return redirect()->route('author.index')->with('success','Berhasil memperbarui data penulis '.$pilihAuthor->nama_penulis);
    }
    public function show(string $id){
        $buku=Buku::where('user_id',Auth::id());
        $pilihAuthor=Author::findOrFail($id);
        return view('author.show',compact(['pilihAuthor','buku']));
    }
    public function destroy(string $id) {
        $pilihAuthor=Author::findOrFail($id);
        $pilihAuthor->delete();
        return redirect()->route('author.index')->with('success','Berhasil menghapus '.$pilihAuthor->nama_penulis);
    }
}
