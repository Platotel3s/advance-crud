<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Perpustakaan')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
</head>
<body class="bg-slate-50 text-slate-800 h-full antialiased font-sans">
    <div class="lg:hidden fixed top-4 left-4 z-50">
        <button id="mobileMenuButton" class="p-2.5 bg-indigo-600 text-white rounded-xl shadow-md hover:bg-indigo-700 active:scale-95 transition-all cursor-pointer">
            <i class="fas fa-bars text-lg w-5 text-center" id="menuIcon"></i>
        </button>
    </div>
    <div class="lg:hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 hidden transition-opacity duration-300" id="mobileMenuOverlay"></div>
    <div class="flex min-h-screen relative overflow-x-hidden">
        <div id="sidebarWrapper" class="fixed lg:sticky top-0 left-0 z-40 h-screen -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            @include('layouts.navigation')
        </div>
        <main class="flex-1 w-full p-6 lg:p-8 pt-20 lg:pt-8 min-w-0 overflow-y-auto">
            <div class="max-w-7xl mx-auto">
                @yield('containt')
            </div>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menuButton = document.getElementById('mobileMenuButton');
            const overlay = document.getElementById('mobileMenuOverlay');
            const sidebar = document.getElementById('sidebarWrapper');
            const menuIcon = document.getElementById('menuIcon');

            function toggleMenu() {
                const isOpen = sidebar.classList.contains('translate-x-0');
                if (isOpen) {
                    sidebar.classList.remove('translate-x-0');
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    overlay.classList.remove('hidden');
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                }
            }
            menuButton.addEventListener('click', toggleMenu);
            overlay.addEventListener('click', toggleMenu);
        });
    </script>
</body>
</html>

