@extends('layouts.app')
@section('title','Daftar member')
@section('containt')
@if(session('success'))
    <div id="success-alert" class="fixed top-5 right-5 z-50 max-w-md w-full bg-white rounded-xl shadow-lg border border-emerald-100 flex flex-col p-4 animate-fade-in-down transition-all duration-300 transform translate-y-0 opacity-100">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 bg-emerald-50 text-emerald-600 p-2 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="flex-1 pt-0.5">
                <p class="text-sm font-semibold text-gray-900">Aksi Berhasil!</p>
                <p class="text-xs text-gray-500 mt-1">{{ session('success') }}</p>
            </div>
            <button onclick="closeAlert()" class="flex-shrink-0 text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-md hover:bg-gray-50">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="w-full bg-gray-100 h-1 mt-3 rounded-full overflow-hidden">
            <div id="alert-progress" class="bg-emerald-500 h-full w-full transition-all linear duration-[4000ms]"></div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const alert = document.getElementById('success-alert');
            const progress = document.getElementById('alert-progress');
            if (alert && progress) {
                setTimeout(() => {
                    progress.style.width = '0%';
                }, 50);
                setTimeout(() => {
                    closeAlert();
                }, 4000);
            }
        });
        function closeAlert() {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.classList.remove('translate-y-0', 'opacity-100');
                alert.classList.add('-translate-y-4', 'opacity-0');
                setTimeout(() => alert.remove(), 300);
            }
        }
    </script>
@endif
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Member Perpustakaan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola seluruh daftar member beserta hak akses mereka di sini.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-900 text-gray-200 text-xs font-semibold uppercase tracking-wider">
                        <th scope="col" class="py-4 px-6 w-[5%] text-center">#</th>
                        <th scope="col" class="py-4 px-6">Nama Member</th>
                        <th scope="col" class="py-4 px-6">Email</th>
                        <th scope="col" class="py-4 px-6 text-center">Hak Akses Buku</th>
                        <th scope="col" class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($users as $key => $pengguna)
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="py-4 px-6 text-center font-medium text-gray-500">
                                {{ $users->firstItem() + $key }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-950">
                                {{ $pengguna->username }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-gray-600">
                                {{ $pengguna->email }}
                            </td>
                            <td class="py-4 px-6">
                                <form action="{{ route('admin.updateAkses', $pengguna->id) }}" method="POST" class="flex flex-row justify-center items-center gap-6">
                                    @csrf
                                    @method('PUT')
                                    <label class="flex items-center gap-1.5 cursor-pointer select-none">
                                        <input type="checkbox" name="can_add_book" onchange="this.form.submit()" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ $pengguna->can_add_book ? 'checked' : '' }}>
                                        <span class="text-xs font-medium text-gray-600 bg-indigo-50 px-1.5 py-0.5 rounded border border-indigo-100">Tambah</span>
                                    </label>

                                    <label class="flex items-center gap-1.5 cursor-pointer select-none">
                                        <input type="checkbox" name="can_edit_book" onchange="this.form.submit()" class="w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500" {{ $pengguna->can_edit_book ? 'checked' : '' }}>
                                        <span class="text-xs font-medium text-gray-600 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-100">Edit</span>
                                    </label>
                                    <label class="flex items-center gap-1.5 cursor-pointer select-none">
                                        <input type="checkbox" name="can_delete_book" onchange="this.form.submit()" class="w-4 h-4 text-rose-600 border-gray-300 rounded focus:ring-rose-500" {{ $pengguna->can_delete_book ? 'checked' : '' }}>
                                        <span class="text-xs font-medium text-gray-600 bg-rose-50 px-1.5 py-0.5 rounded border border-rose-100">Hapus</span>
                                    </label>
                                </form>
                            </td>

                            <td class="py-4 px-6 font-semibold flex flex-row justify-center items-center gap-3">
                                <a href="#" class="py-2 px-3 font-semibold rounded-md bg-yellow-500 hover:bg-yellow-600 cursor-pointer text-black text-xs">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="post" action="{{route('admin.hapusMember',$pengguna->id)}}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus member ini?')">
                                    @csrf
                                    <button type="submit" class="py-2 px-3 font-semibold bg-red-500 hover:bg-red-600 cursor-pointer rounded-md text-white text-xs">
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
                                    <p class="text-base font-medium text-gray-500">Belum ada data member</p>
                                    <p class="text-xs text-gray-400">Silakan daftarkan member baru terlebih dahulu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6 flex justify-center">
        {{ $users->links() }}
    </div>
</div>
@endsection

