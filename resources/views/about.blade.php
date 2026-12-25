<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                <a href="{{ route('beranda') }}#klasemen-medali"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Klasemen</a>
                <a href="{{ route('beranda') }}#jadwal-pertandingan"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Jadwal</a>
                <a href="{{ route('beranda') }}#dokumentasi"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">Dokumentasi</a>
                <a href="/admin"
                    class="menu-link mt-2 rounded-lg border border-slate-200 px-3 py-2 font-medium text-blue-700 transition hover:bg-[#D9EAFF]">Panel
                    Admin</a>
            </nav>
        </aside>
    </div>

    <main class="mx-auto max-w-6xl space-y-12 px-4 py-10 text-slate-900">
        <section class="space-y-6">
            <h1 class="text-2xl font-bold text-blue-700 sm:text-3xl">Tentang</h1>

            <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-12">
                <div class="md:col-span-5">
                    <div class="overflow-hidden rounded-3xl shadow-sm">
                        <img src="{{ asset('images/hero-image-2-transparent.png') }}"
                            alt="Insan BRILiaN Brilian Sportacular 2026" class="h-full w-full object-cover">
                    </div>
                </div>

                <div class="space-y-4 md:col-span-7">
                    <img src="{{ asset('images/logo-briliansportartcular.png') }}" alt="Brilian Sportacular"
                        class="h-20 w-auto object-contain sm:h-24">

                    <p class="max-w-xl text-sm leading-relaxed text-slate-700 sm:text-base">
                        Brilian Sportacular 2026 merupakan ajang olahraga dan seni terbesar bagi Insan BRILiaN di
                        seluruh Indonesia. Melalui kompetisi yang menjunjung sportivitas dan sebagai ruang berekspresi,
                        ajang ini menjadi kesempatan untuk saling mengenal, mempererat komunikasi dan kolaborasi lintas
                        unit kerja, serta menjaring talenta di bidang olahraga dan seni.
                    </p>

                    <p class="text-sm font-medium text-blue-700">
                        15 – 20 November 2026
                    </p>
                </div>
            </div>
        </section>

        <section class="space-y-5">
            @php
                $daftarCabang = $cabangList ?? ($sports ?? collect());
            @endphp

            <h2 class="text-xl font-bold text-blue-700 sm:text-2xl">
                {{ $daftarCabang->count() }} cabang yang dipertandingkan
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($daftarCabang as $cabang)
                    <div
                        class="flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                        <span class="text-center text-sm font-semibold text-slate-900">
                            {{ $cabang->nama_cabang ?? $cabang->name }}
                        </span>
                    </div>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-slate-200 bg-white px-5 py-8 text-center text-sm text-slate-500">
                        Belum ada cabang lomba terdaftar.
                    </div>
                @endforelse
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
