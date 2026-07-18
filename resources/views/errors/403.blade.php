<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - 403</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 h-full flex items-center justify-center antialiased font-sans p-4">
    <div class="max-w-md w-full text-center bg-white p-8 rounded-2xl shadow-xl shadow-slate-100 border border-slate-100/80">
        <div class="relative w-32 h-32 mx-auto mb-6 flex items-center justify-center bg-rose-50 rounded-full text-rose-500">
            <div class="absolute inset-0 rounded-full bg-rose-100/50 animate-ping"></div>
            <i class="fas fa-shield-alt text-5xl relative z-10"></i>
            <span class="absolute -top-1 -right-1 bg-slate-800 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm">403</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-800 mb-2 tracking-tight">Akses Dilarang</h1>
        <p class="text-sm text-slate-500 leading-relaxed mb-8">
            Maaf, Anda tidak memiliki izin atau hak akses untuk melihat halaman ini. Silakan hubungi admin jika ini sebuah kesalahan.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('book.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl shadow-md shadow-slate-200 transition-all duration-200 active:scale-98 cursor-pointer">
                <i class="fas fa-home text-xs"></i>
                <span>Ke Halaman Utama</span>
            </a>
            <button onclick="history.back()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-sm rounded-xl transition-all duration-200 active:scale-98 cursor-pointer">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Kembali</span>
            </button>
        </div>
    </div>

</body>
</html>

