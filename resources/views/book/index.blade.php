@extends('layouts.app')
@section('title','Lobi member')
@section('containt')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Koleksi Buku</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola seluruh daftar buku yang kamu miliki di sini.</p>
        </div>
        <div>
            <a href="{{ route('book.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Buku Baru
            </a>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900 text-gray-200 text-xs font-semibold uppercase tracking-wider">
                        <th scope="col" class="py-4 px-6 w-[5%] text-center">#</th>
                        <th scope="col" class="py-4 px-6">Judul Buku</th>
                        <th scope="col" class="py-4 px-6">Penulis</th>
                        <th scope="col" class="py-4 px-6">Penerbit</th>
                        <th scope="col" class="py-4 px-6">Tahun Terbit</th>
                        <th scope="col" class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($books as $key => $buku)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="py-4 px-6 text-center font-medium text-gray-500">
                                {{ $books->firstItem() + $key }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-950">
                                {{ $buku->judul }}
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                @if($buku->penulis->isNotEmpty())
                                    {{ $buku->penulis->implode('nama_penulis', ', ') }}
                                @else
                                    <span class="text-gray-400 italic">Tidak ada penulis</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                {{ $buku->penerbit->nama_penerbit ?? 'Tanpa Penerbit' }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if(isset($buku->tahun->tahun))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                        {{ $buku->tahun->tahun }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 flex flex-row justify-center gap-2">
                                <a href="{{route('book.edit',$buku->id)}}" class="py-2 px-3 rounded-md bg-yellow-500 hover:bg-yellow-600 text-black cursor-pointer">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{route('book.delete',$buku->id)}}" method="post">
                                    @csrf
                                    <button type="submit" class="py-2 px-3 rounded-md bg-red-500 hover:bg-red-600 cursor-pointer text-white">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-gray-400 bg-gray-50/50">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    <p class="text-base font-medium text-gray-500">Belum ada data buku</p>
                                    <p class="text-xs text-gray-400">Silakan tambah data terlebih dahulu untuk mengisi koleksi kamu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6 flex justify-center">
        {{ $books->links() }}
    </div>
</div>
@endsection
