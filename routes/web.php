<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\TahunController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::controller(MemberController::class)->group(function(){
    Route::get('register','register')->name('register');
    Route::get('login','login')->name('login');
    Route::post('daftar','daftar')->name('daftar');
    Route::post('masuk','masuk')->name('masuk');
    Route::post('logout','logout')->name('keluar');
});

Route::middleware(['auth','role:member'])->group(function(){
    Route::controller(AuthorController::class)->group(function(){
        Route::get('author/index','index')->name('author.index');
        Route::get('auhtor/create','create')->name('author.create');
        Route::post('author/store','store')->name('author.store');
        Route::get('author/{id}/edit','edit')->name('author.edit');
        Route::get('author/{id}/show','show')->name('author.show');
        Route::put('author/{id}/update','update')->name('author.update');
        Route::post('author/{id}/delete','destroy')->name('author.delete');
    });
    Route::controller(PenerbitController::class)->group(function(){
        Route::get('penerbit/index','index')->name('penerbit.index');
        Route::get('penerbit/create','create')->name('penerbit.create');
        Route::post('penerbit/store','store')->name('penerbit.store');
        Route::get('penerbit/{id}/edit','edit')->name('penerbit.edit');
        Route::get('penerbit/{id}/show','show')->name('penerbit.show');
        Route::put('penerbit/{id}/update','update')->name('penerbit.update');
        Route::post('penerbit/{id}/delete','destroy')->name('penerbit.delete');
    });
    Route::controller(TahunController::class)->group(function(){
        Route::get('years/index','index')->name('year.index');
        Route::get('year/create','create')->name('year.create');
        Route::post('year/store','store')->name('year.penerbit');
        Route::get('year/{id}/edit','edit')->name('year.edit');
        Route::get('year/{id}/show','show')->name('year.show');
        Route::put('year/{id}/update','update')->name('year.update');
        Route::post('year/{id}/delete','destroy')->name('year.delete');
    });
    Route::controller(BukuController::class)->group(function(){
        Route::get('books/index','index')->name('book.index');
        Route::get('book/create','create')->name('book.create');
        Route::post('book/store','store')->name('book.store');
        Route::get('book/{id}/edit','edit')->name('book.edit');
        Route::get('book/{id}/show','show')->name('book.show');
        Route::put('book/{id}/update','update')->name('book.update');
        Route::post('book/{id}/delete','destroy')->name('book.delete');
    });
});

Route::middleware(['auth','role:admin'])->group(function(){
    Route::controller(AdminController::class)->group(function(){
        Route::get('dashboard','dashboard')->name('admin.dashboard');
        Route::get('usersList','usersList')->name('admin.usersList');
        Route::post('hapusMember/{id}','hapusMember')->name('admin.hapusMember');
        Route::put('updateAkses/{id}','updateAkses')->name('admin.updateAkses');
    });
});
