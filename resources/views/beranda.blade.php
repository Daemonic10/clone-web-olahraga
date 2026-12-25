<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-5">
            <a href="{{ route('beranda') }}" class="shrink-0">
                <img class="w-24 sm:w-32" src="{{ asset('images/logo-danantara-indonesia.webp') }}"
                    alt="Danantara Indonesia">
            </a>

            <nav class="hidden items-center gap-2 text-sm md:flex">
                <a href="{{ route('beranda') }}"
                    class="rounded-lg px-3 py-1.5 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Home</a>
                <a href="{{ route('klasemen') }}"
                    class="rounded-lg px-3 py-1.5 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Klasemen</a>
                <a href="{{ route('about') }}"
                    class="rounded-lg px-3 py-1.5 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">About</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('beranda') }}" class="shrink-0">
                    <img class="w-20 sm:w-24" src="{{ asset('images/logo-bri.png') }}" alt="Bank BRI">
                </a>
                <button type="button" id="open-menu-btn" aria-label="Buka menu"
                    class="rounded-lg bg-[#D9EAFF] px-3 py-2 text-sm font-medium text-[#85909B] transition hover:text-blue-700">
                    &#9776;
                </button>
            </div>
        </div>
    </header>

    <div id="menu-drawer" class="fixed inset-0 z-50 hidden justify-end">
        <div id="menu-backdrop" class="fixed inset-0 bg-black/40"></div>
        <aside class="relative z-10 flex h-full w-72 flex-col bg-white p-5 text-slate-800 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <span class="font-bold text-blue-950">Menu</span>
                <button type="button" id="close-menu-btn" aria-label="Tutup menu"
                    class="rounded-lg px-2 py-1 text-slate-500 transition hover:bg-[#D9EAFF] hover:text-blue-700">
                    &times;
                </button>
            </div>
            <nav class="mt-4 flex flex-col gap-2 text-sm">
                <a href="{{ route('beranda') }}"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Home</a>
                <a href="{{ route('klasemen') }}"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Klasemen</a>
                <a href="{{ route('beranda') }}"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">About</a>
                <a href="/admin"
                    class="menu-link mt-2 rounded-lg border border-slate-200 px-3 py-2 font-medium text-blue-700 transition hover:bg-[#D9EAFF]">Panel
                    Admin</a>
            </nav>
        </aside>
    </div>

    <main class="mx-auto max-w-6xl space-y-10 px-4 py-8">
        <div class="flex items-center justify-center rounded-2xl p-6">
            <div class="flex w-full flex-col items-center justify-center gap-6 md:flex-row md:gap-8">
                <h1 class="flex justify-center">
                    <img class="h-auto w-56 object-contain sm:w-64"
                        src="{{ asset('images/hero-image-2-transparent.png') }}" alt="">
                </h1>
                <div class="flex justify-center">
                    <img class="h-auto w-56 object-contain sm:w-64"
                        src="{{ asset('images/logo-briliansportartcular.png') }}" alt="">
                </div>
            </div>
        </div>

        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-blue-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Live Streaming</h2>
            </div>

            <div class="rounded-full border border-slate-200 bg-white px-6 py-4 text-sm text-slate-600 shadow-sm">
                Belum ada siaran langsung hari ini.
            </div>
        </section>

        <section id="jadwal-pertandingan" class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-blue-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Jadwal Pertandingan</h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @forelse ($cabangList as $cabang)
                    <a href="{{ route('schedule.cabang', $cabang) }}"
                        class="group flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2.5 shadow-sm transition hover:border-blue-300 hover:shadow">
                        <div class="flex min-w-0 items-center gap-3">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white">
                                <span
                                    class="text-sm font-bold">{{ strtoupper(substr($cabang->nama_cabang, 0, 1)) }}</span>
                            </div>

                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-blue-950 group-hover:text-blue-600">
                                    {{ $cabang->nama_cabang }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Olahraga
                                </p>
                            </div>
                        </div>

                        <span
                            class="pr-2 text-lg text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-blue-600">
                            &rsaquo;
                        </span>
                    </a>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-slate-200 bg-white px-6 py-4 text-sm text-slate-500">
                        Belum ada cabang lomba.
                    </div>
                @endforelse
            </div>
        </section>

        <section id="daftar-pertandingan" class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-sky-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Untuk Kamu Yang Ketinggalan</h2>
            </div>

            <div class="rounded-3xl border border-slate-300 bg-white p-5 sm:p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($pertandinganList as $match)
                        @php
                            $cabangName = $match->cabangLomba?->nama_cabang ?? 'Pertandingan';
                            $timA = $match->timA?->nama_tim_peserta;
                            $timB = $match->timB?->nama_tim_peserta;
                            $matchup = $timA && $timB ? "{$timA} vs {$timB}" : $timA ?? $timB;
                        @endphp

                        <div
                            class="group block overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-0.5">
                            <div
                                class="relative flex aspect-video items-center justify-center overflow-hidden rounded-2xl border-8 border-sky-600 bg-white px-4 text-center">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-700">
                                        <img src="{{ asset('images/hero-image-2-transparent.png') }}" alt=""
                                            class="w-full h-full">
                                    </p>
                                </div>
                            </div>

                            <div class="px-4 py-3.5 shadow-2xl">
                                <p class="truncate text-sm font-bold text-black">
                                    {{ $matchup ?? $cabangName }}
                                </p>
                                <p class="mt-0.5 truncate text-xs text-slate-700">
                                    {{ $cabangName }}{{ !empty($match->lokasi_lapangan) ? ' · ' . $match->lokasi_lapangan : '' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div
                            class="col-span-full rounded-2xl border border-slate-200 py-10 text-center text-sm text-slate-500">
                            Belum ada pertandingan yang bisa ditampilkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="dokumentasi" class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-blue-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Dokumentasi</h2>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @forelse ($dokumentasiList as $doc)
                    @php
                        $isBlue = $loop->index % 2 === 0;
                    @endphp

                    <a href="{{ $doc->url_media ?: '#' }}" target="_blank" rel="noopener noreferrer"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-blue-700 hover:shadow-md">
                        <div
                            class="relative flex aspect-square items-center justify-center overflow-hidden p-3 {{ $isBlue ? 'bg-blue-700' : 'bg-slate-50' }}">
                            @if (!empty($doc->url_thumbnail))
                                <img src="{{ $doc->url_thumbnail }}" alt="{{ $doc->judul_media }}"
                                    class="h-full w-full rounded-xl object-cover">
                            @else
                                <span
                                    class="text-center text-xs font-extrabold {{ $isBlue ? 'text-white' : 'text-blue-700' }}">
                                    {{ $doc->jenis_media }}
                                </span>
                            @endif
                        </div>

                        <div class="border-t border-slate-100 bg-white px-3.5 py-2.5">
                            <p class="truncate text-xs font-bold text-slate-900">
                                {{ $doc->judul_media }}
                            </p>

                        </div>
                    </a>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-dashed border-slate-200 py-8 text-center text-sm text-slate-500">
                        Belum ada dokumentasi cabang olahraga.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center gap-3">
                <span class="h-7 w-1 rounded-full bg-sky-700"></span>
                <h2 class="text-2xl font-bold text-blue-700">Livw Comment</h2>
            </div>


            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
                <div class="h-full rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-5">
                    <h3 class="mb-4 text-base font-bold text-black">Kirim Dukungan</h3>

                    <form action="{{ route('store.comment') }}" method="POST" class="space-y-3">
                        @csrf

                        <div>
                            <input type="text" name="author_name" value="{{ old('author_name') }}"
                                placeholder="Masukkan nama"
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-black placeholder:text-slate-500 focus:border-sky-500 focus:outline-none">
                            @error('author_name')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <textarea name="message" rows="4" placeholder="Masukkan komentar"
                                class="w-full resize-y rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-black placeholder:text-slate-500 focus:border-sky-500 focus:outline-none">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="rounded-full bg-sky-700 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-600">
                            Kirim
                        </button>
                    </form>
                </div>

                <div class="max-h-[430px] space-y-3 overflow-y-auto pr-1 lg:col-span-7">
                    @forelse ($dukunganList as $item)
                        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                            <p class="text-sm font-bold text-sky-700">
                                {{ $item['author_name'] }}
                            </p>
                            <p class="mt-0.5 text-xs text-slate-400">
                                {{ $item['waktu'] }}
                            </p>
                            <p class="mt-2 text-sm text-slate-700">
                                {{ $item['message'] }}
                            </p>
                        </div>
                    @empty
                        <div
                            class="rounded-2xl border border-slate-200 bg-white px-5 py-10 text-center text-xs text-slate-500">
                            Belum ada dukungan.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

    </main>
    <footer class="mt-16 w-full bg-blue-700 py-10 text-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-center gap-5 px-4">
            <div
                class="flex flex-wrap items-center justify-center gap-6 rounded-2xl bg-white px-7 py-4 shadow-sm sm:gap-8">
                <img src="{{ asset('images/logo-briliansportartcular.png') }}" alt="Brilian Sportacular"
                    class="h-11 w-auto object-contain sm:h-12">
                <img src="{{ asset('images/logo-brilian-wellbeing.png') }}" alt="Brilian Well-being"
                    class="h-11 w-auto object-contain sm:h-12">
                <img src="{{ asset('images/logo-brilian-comunity.png') }}" alt="Brilian Community"
                    class="h-11 w-auto object-contain sm:h-12">
            </div>

            <p class="text-center text-xs text-white/90 sm:text-sm">
                &copy; {{ date('Y') }} PT Bank Rakyat Indonesia (Persero) Tbk.
            </p>
        </div>
    </footer>

    <script>
        (function() {
            const drawer = document.getElementById('menu-drawer');
            const openBtn = document.getElementById('open-menu-btn');
            const closeBtn = document.getElementById('close-menu-btn');
            const backdrop = document.getElementById('menu-backdrop');
            const links = document.querySelectorAll('#menu-drawer .menu-link');

            function openMenu() {
                drawer.classList.remove('hidden');
                drawer.classList.add('flex');
            }

            function closeMenu() {
                drawer.classList.add('hidden');
                drawer.classList.remove('flex');
            }

            openBtn?.addEventListener('click', openMenu);
            closeBtn?.addEventListener('click', closeMenu);
            backdrop?.addEventListener('click', closeMenu);
            links.forEach((link) => link.addEventListener('click', closeMenu));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });
        })();
    </script>
</body>

</html>
