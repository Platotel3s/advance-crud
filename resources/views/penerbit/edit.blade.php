@extends('layouts.app')
@section('title', 'Edit Penerbit')
@section('containt')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <a href="{{ route('penerbit.index') }}" class="text-sm text-gray-500 hover:text-gray-900 inline-flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar Penerbit
        </a>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Ubah Data Penulis</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui informasi nama penerbit di bawah ini.</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden p-6 sm:p-8">
        <form action="{{ route('penerbit.update', $pilihPenerbit->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="nama_penulis" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap Penulis</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="text" name="nama_penerbit" id="nama_penerbit" value="{{ old('nama_penerbit', $pilihPenerbit->nama_penerbit) }}"
                               class="w-full px-4 py-3 border @error('nama_penulis') border-red-300 focus:ring-red-500 focus:border-red-500 @else border-gray-300 focus:ring-gray-900 focus:border-gray-900 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-2 text-sm text-gray-900 focus:ring-offset-0"
                               placeholder="Nama penerbit" required>
                    </div>
                    @error('nama_penulis')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-100 flex items-center justify-between text-xs text-gray-500">
                    <span>Terakhir diubah oleh: <strong class="text-gray-700">{{ $author->user->username ?? 'Sistem' }}</strong></span>
                    <span>Waktu daftar: {{ $pilihPenerbit->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('author.index') }}" class="px-4 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-yellow-500 hover:bg-yellow-600 rounded-lg shadow-sm transition-colors cursor-pointer text-black">
                        Perbarui Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
