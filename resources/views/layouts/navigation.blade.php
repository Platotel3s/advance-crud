<nav class="w-64 min-h-screen bg-white border-r border-slate-100 flex flex-col justify-between p-4 shadow-sm">
    <div class="flex flex-col gap-6">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
            <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-semibold text-lg shadow-inner">
                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
            </div>
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Selamat Datang</span>
                <span class="text-sm font-semibold text-slate-700 tracking-wide">{{ Auth::user()->username }}</span>
                <span class="text-sm font-semibold text-slate-700 tracking-wide">{{ Auth::user()->role }}</span>
            </div>
        </div>
        <div class="flex flex-col gap-1.5">
            <span class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Menu Utama</span>
            @if (Auth::user()->role==='admin')
                <a href="{{route('admin.usersList')}}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60 transition-all duration-200 group">
                    <i class="fas fa-person text-slate-400 group-hover:text-indigo-500 transition-colors w-5 text-center"></i>
                    <span>Daftar Member</span>
                </a>
            @else
                <a href="{{ route('book.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60 transition-all duration-200 group">
                    <i class="fas fa-book text-slate-400 group-hover:text-indigo-500 transition-colors w-5 text-center"></i>
                    <span>Daftar Buku</span>
                </a>
                <a href="{{ route('author.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60 transition-all duration-200 group">
                    <i class="fas fa-feather text-slate-400 group-hover:text-indigo-500 transition-colors w-5 text-center"></i>
                    <span>Daftar Penulis</span>
                </a>
                <a href="{{ route('penerbit.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60 transition-all duration-200 group">
                    <i class="fas fa-building text-slate-400 group-hover:text-indigo-500 transition-colors w-5 text-center"></i>
                    <span>Daftar Penerbit</span>
                </a>
                <a href="{{ route('year.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60 transition-all duration-200 group">
                    <i class="fas fa-calendar-alt text-slate-400 group-hover:text-indigo-500 transition-colors w-5 text-center"></i>
                    <span>Daftar Tahun</span>
                </a>
            @endif
        </div>
    </div>
    <div class="pt-4 border-t border-slate-100">
        <form method="post" action="{{ route('keluar') }}" class="w-full">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-semibold text-white bg-rose-500 hover:bg-rose-600 active:scale-[0.98] shadow-md shadow-rose-100 transition-all duration-200 cursor-pointer">
                <i class="fas fa-sign-out-alt"></i>
                <span>Keluar Aplikasi</span>
            </button>
        </form>
    </div>
</nav>
