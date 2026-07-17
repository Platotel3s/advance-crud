@extends('layouts.app')
@section('title','Buku Baru')
@section('containt')
<div class="max-w-2xl mx-auto px-4">
    <div class="mb-6">
        <a href="{{ route('book.index') }}" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Buku
        </a>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gray-900 px-6 py-4">
            <h2 class="text-xl font-bold text-white">Tambah Koleksi Buku Baru</h2>
            <p class="text-xs text-gray-400 mt-1">Isi formulir di bawah ini dengan lengkap untuk menambahkan buku baru.</p>
        </div>
        <form action="{{ route('book.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Buku</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Laskar Pelangi"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('judul') border-red-500 ring-1 ring-red-500 @enderror">
                @error('judul')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="author_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Penulis (Bisa pilih lebih dari satu)</label>
                <select id="author_id" name="author_id[]" multiple size="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('author_id') border-red-500 @enderror">
                    @foreach($penulis as $p)
                        <option value="{{ $p->id }}" {{ collect(old('author_id'))->contains($p->id) ? 'selected' : '' }}>
                            {{ $p->nama_penulis }}
                        </option>
                    @endforeach
                </select>
                <p class="text-[11px] text-gray-400 mt-1">Tahan tombol <kbd class="bg-gray-100 px-1 border rounded text-xs">Ctrl</kbd> (Windows) atau <kbd class="bg-gray-100 px-1 border rounded text-xs">Cmd</kbd> (Mac) untuk memilih lebih dari 1 penulis.</p>
                @error('author_id')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="penerbit_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Penerbit</label>
                    <select id="penerbit_id" name="penerbit_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('penerbit_id') border-red-500 @enderror">
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach($penerbit as $pb)
                            <option value="{{ $pb->id }}" {{ old('penerbit_id') == $pb->id ? 'selected' : '' }}>
                                {{ $pb->nama_penerbit }}
                            </option>
                        @endforeach
                    </select>
                    @error('penerbit_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="tahun_id" class="block text-sm font-semibold text-gray-700 mb-1.5">Tahun Terbit</label>
                    <select id="tahun_id" name="tahun_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tahun_id') border-red-500 @enderror">
                        <option value="">-- Pilih Tahun --</option>
                        @foreach($tahun as $th)
                            <option value="{{ $th->id }}" {{ old('tahun_id') == $th->id ? 'selected' : '' }}>
                                {{ $th->tahun }}
                            </option>
                        @endforeach
                    </select>
                    @error('tahun_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                <a href="{{ route('book.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg shadow-sm transition-colors focus:outline-none">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
