@extends('layouts.app')
@section('title', 'Detail Penulis')
@section('containt')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('author.index') }}" class="text-sm text-gray-500 hover:text-gray-900 inline-flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Daftar Penulis
            </a>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $pilihAuthor->nama_penulis }}</h1>
            <p class="text-sm text-gray-500 mt-1">ID Penulis: #{{ $pilihAuthor->id }} • Terdaftar sejak {{ $pilihAuthor->created_at->format('d M Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('author.edit', $pilihAuthor->id) }}" class="py-2.5 px-4 font-semibold text-sm rounded-lg bg-yellow-500 hover:bg-yellow-600 text-black shadow-sm transition-all inline-flex items-center gap-1.5">
                <i class="fas fa-edit text-xs"></i> Ubah Profil
            </a>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 self-start">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Informasi Penulis</h2>
            <div class="space-y-4 text-sm">
                <div>
                    <span class="block text-xs text-gray-400 font-medium uppercase">Nama Sistem Pembuat</span>
                    <span class="font-semibold text-gray-900">{{ $pilihAuthor->user->username ?? 'Tidak Diketahui' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-medium uppercase">Email Admin Pembuat</span>
                    <span class="font-medium text-gray-600">{{ $pilihAuthor->user->email ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-medium uppercase">Total Karya Buku</span>
                    <span class="px-2 py-0.5 text-xs font-bold bg-indigo-50 text-indigo-700 rounded border border-indigo-100">
                        {{ $pilihAuthor->buku->count() }} Judul Buku
                    </span>
                </div>
            </div>
        </div>
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-sm font-bold text-gray-900">Daftar Buku yang Ditulis</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-xs font-semibold uppercase tracking-wider border-b border-gray-200">
                            <th scope="col" class="py-3 px-6 w-[10%] text-center">#</th>
                            <th scope="col" class="py-3 px-6">Judul Buku</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($pilihAuthor->buku as $index => $buku)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-3 px-6 text-center font-medium text-gray-400">{{ $index + 1 }}</td>
                                <td class="py-3 px-6 font-semibold text-gray-900 hover:text-indigo-600">
                                    {{ $buku->judul }} <!-- Pastikan nama kolom judul di tabel bukumu sesuai -->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-8 px-6 text-center text-gray-400">
                                    <p class="text-xs">Belum ada karya buku terdaftar untuk penulis ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
