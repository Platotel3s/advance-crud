@extends('layouts.app')
@section('title', 'Tambah Penulis')
@section('containt')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('author.index') }}" class="text-sm text-gray-500 hover:text-gray-900 inline-flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar Penulis
        </a>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Tambah Penulis Baru</h1>
        <p class="text-sm text-gray-500 mt-1">Masukkan informasi penulis baru ke dalam sistem perpustakaan.</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden p-6 sm:p-8">
        <form action="{{ route('author.store') }}" method="POST">
            @csrf
            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
            <div class="space-y-6">
                <div>
                    <label for="nama_penulis" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap Penulis</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="nama_penulis" id="nama_penulis" value="{{ old('nama_penulis') }}"
                               class="w-full px-4 py-3 border @error('nama_penulis') border-red-300 focus:ring-red-500 focus:border-red-500 @else border-gray-300 focus:ring-gray-900 focus:border-gray-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-2 text-sm text-gray-900 placeholder-gray-400"
                               placeholder="Contoh: Tere Liye, Andrea Hirata" required>
                    </div>
                    @error('nama_penulis')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('author.index') }}" class="px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-gray-900 hover:bg-gray-800 rounded-lg shadow-sm transition-colors cursor-pointer">
                        Simpan Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
