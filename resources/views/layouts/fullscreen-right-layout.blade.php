<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="afk-timeout" content="{{ config('session.afk_timeout', 1800) }}">

    <title>{{ $title ?? 'Griya Mahasiswa' }} | Griya Mahasiswa</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Theme Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                        'light';
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
                    }
                }
            });
        });
    </script>

    <!-- Apply dark mode immediately to prevent flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark', 'bg-gray-900');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark', 'bg-gray-900');
            }
        })();
    </script>
</head>

<body x-data="{ 'loaded': true }" class="bg-white dark:bg-gray-900 min-h-screen">

    <div class="relative z-1 bg-white p-4 sm:p-0 dark:bg-gray-900 min-h-screen">
        <div class="relative flex min-h-screen w-full flex-col justify-center sm:p-0 lg:flex-row dark:bg-gray-900">
            
            <!-- Left Side: Brand Banner & Graphic (Desktop) -->
            <div class="bg-brand-950 relative hidden min-h-screen w-full items-center lg:grid lg:w-1/2 dark:bg-white/5 overflow-hidden">
                <div class="z-1 flex items-center justify-center p-8">
                    <x-common.common-grid-shape />
                    <div class="flex max-w-xs flex-col items-center">
                        <a href="{{ url('/') }}" class="mb-4 block">
                            <img class="dark:hidden h-10 w-auto" src="{{ asset('images/dkpti/dkpti-dark.webp') }}" alt="Griya Mahasiswa" />
                            <img class="hidden dark:block h-10 w-auto" src="{{ asset('images/dkpti/dkpti-light.webp') }}" alt="Griya Mahasiswa" />
                        </a>
                        <p class="text-center text-gray-500 dark:text-white/60 text-sm">
                            {{ $bannerText ?? 'Griya Mahasiswa - Sistem Peminjaman Ruangan' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Content Area -->
            <div class="flex w-full flex-1 flex-col justify-center min-h-screen lg:w-1/2 overflow-y-auto">
                <div class="mx-auto flex w-full max-w-xl flex-1 flex-col justify-center p-6 sm:p-8 lg:p-12">
                    <!-- Mobile Logo (Screens smaller than lg) -->
                    <div class="mb-8 flex justify-center lg:hidden">
                        <a href="{{ url('/') }}">
                            <img class="dark:hidden h-9 w-auto" src="{{ asset('images/dkpti/dkpti-dark.webp') }}" alt="Griya Mahasiswa" />
                            <img class="hidden dark:block h-9 w-auto" src="{{ asset('images/dkpti/dkpti-light.webp') }}" alt="Griya Mahasiswa" />
                        </a>
                    </div>

                    @yield('content')
                </div>
            </div>

            <!-- Theme Toggle Switch (Floating bottom right) -->
            <div class="fixed right-6 bottom-6 z-50">
                <button
                    type="button"
                    class="relative inline-flex h-9 w-16 items-center justify-between rounded-full bg-white/90 p-1 border border-gray-200 shadow-md backdrop-blur-xs transition-colors dark:bg-gray-800/90 dark:border-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 dark:focus-visible:ring-brand-300 dark:focus-visible:ring-offset-gray-900 cursor-pointer"
                    @click="$store.theme.toggle()"
                    :aria-label="$store.theme.theme === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
                    :title="$store.theme.theme === 'dark' ? 'Mode Gelap (Klik untuk Terang)' : 'Mode Terang (Klik untuk Gelap)'">
                    
                    <!-- Sliding Thumb -->
                    <span
                        class="absolute top-1 left-1 flex h-7 w-7 items-center justify-center rounded-full bg-white shadow-theme-xs transition-transform duration-300 ease-in-out dark:bg-gray-900 border border-gray-100 dark:border-gray-800"
                        :class="$store.theme.theme === 'dark' ? 'translate-x-7' : 'translate-x-0'">
                    </span>

                    <!-- Sun Icon (Light Mode) -->
                    <span class="z-10 flex h-7 w-7 items-center justify-center text-xs transition-colors duration-200"
                        :class="$store.theme.theme === 'light' ? 'text-warning-500 font-semibold' : 'text-gray-500 dark:text-gray-400'">
                        <i class="fa-solid fa-sun text-sm"></i>
                    </span>

                    <!-- Moon Icon (Dark Mode) -->
                    <span class="z-10 flex h-7 w-7 items-center justify-center text-xs transition-colors duration-200"
                        :class="$store.theme.theme === 'dark' ? 'text-brand-300 font-semibold' : 'text-gray-500 dark:text-gray-400'">
                        <i class="fa-solid fa-moon text-sm"></i>
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Global Toast Notification Container -->
    <x-common.toast />

</body>

@stack('scripts')

</html>
