<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan - 404</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 h-full flex items-center justify-center antialiased font-sans p-4">
    <div class="max-w-md w-full text-center bg-white p-8 rounded-2xl shadow-xl shadow-slate-100 border border-slate-100/80">
        <div class="relative w-32 h-32 mx-auto mb-6 flex items-center justify-center bg-indigo-50 rounded-full text-indigo-600 animate-bounce">
            <i class="fas fa-compass text-5xl"></i>
            <span class="absolute -top-1 -right-1 bg-rose-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm">404</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-800 mb-2 tracking-tight">Halaman Tidak Ditemukan</h1>
        <p class="text-sm text-slate-500 leading-relaxed mb-8">
            Waduh! Alamat URL yang Anda tuju tidak ada atau mungkin sudah dipindahkan ke lokasi lain. Yuk, balik ke dashboard.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('book.index') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-xl shadow-md shadow-indigo-100 transition-all duration-200 active:scale-98 cursor-pointer">
                <i class="fas fa-home text-xs"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <button onclick="history.back()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition-all duration-200 active:scale-98 cursor-pointer">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Halaman Sebelumnya</span>
            </button>
        </div>
    </div>
</body>
</html>

