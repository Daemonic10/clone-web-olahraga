<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900 antialiased">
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
                <a href="{{ route('about') }}"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">About</a>
                <a href="/admin"
                    class="menu-link mt-2 rounded-lg border border-slate-200 px-3 py-2 font-medium text-blue-700 transition hover:bg-[#D9EAFF]">Panel
                    Admin</a>
            </nav>
        </aside>
    </div>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        <h1 class="text-3xl font-bold tracking-tight text-blue-700 sm:text-4xl lg:text-[2.75rem] lg:leading-tight">
            Jadwal Pertandingan {{ $cabang?->nama_cabang ?? 'Semua Cabang' }}
        </h1>

        @forelse ($scheduleDays as $day)
            <section id="jadwal-pertandingan" class="mt-8 space-y-5">
                <span
                    class="inline-flex rounded-2xl bg-blue-700 px-5 py-2.5 text-base font-medium text-white shadow-md sm:text-lg">
                    {{ $day['label'] }}
                </span>

                <div class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-sm">
                    <div
                        class="border-b border-slate-300 bg-slate-100 px-4 py-2.5 text-center text-sm font-medium text-slate-600">
                        {{ $cabang?->nama_cabang ?? 'Semua cabang' }} &middot; {{ $day['matches']->count() }}
                        pertandingan
                    </div>

                    <div class="divide-y divide-slate-300">
                        @foreach ($day['matches'] as $match)
                            @php
                                $statusLomba = $match->status_lomba ?? 'Terjadwal';
                                $isSelesai = $statusLomba === 'Selesai';
                                $isBerlangsung = $statusLomba === 'Berlangsung';

                                $statusDot = match ($statusLomba) {
                                    'Selesai' => 'bg-slate-500',
                                    'Berlangsung' => 'bg-emerald-500',
                                    default => 'bg-blue-600',
                                };

                                $skorA = $match->skor_a ?? 0;
                                $skorB = $match->skor_b ?? 0;

                                $teams = collect([
                                    [
                                        'name' => $match->timA?->nama_tim_peserta,
                                        'score' => $skorA,
                                        'is_winner' => $isSelesai && $skorA > $skorB,
                                    ],
                                    [
                                        'name' => $match->timB?->nama_tim_peserta,
                                        'score' => $skorB,
                                        'is_winner' => $isSelesai && $skorB > $skorA,
                                    ],
                                ])->filter(fn($team) => !empty($team['name']));

                                $judulMatch =
                                    $teams->count() === 2
                                        ? $teams->pluck('name')->implode(' vs ')
                                        : $teams->first()['name'] ?? ($cabang?->nama_cabang ?? 'Pertandingan');

                                $lokasi = $match->lokasi_lapangan ?: 'Lokasi Belum Ditentukan';
                                $waktuMulai = $match->tanggal_tanding ?? null;
                            @endphp

                            <article class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_13rem]">
                                <div class="px-4 py-4 sm:px-5">
                                    <h2 class="text-base font-medium uppercase leading-snug text-slate-950 sm:text-lg">
                                        {{ $judulMatch }}
                                    </h2>

                                    @if ($teams->isNotEmpty())
                                        <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                            @foreach ($teams as $team)
                                                @php
                                                    $highlighted = !$isSelesai || $team['is_winner'];
                                                @endphp
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold {{ $highlighted ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-700' }}">
                                                    @if ($team['is_winner'])
                                                        <span aria-hidden="true">&#10003;</span>
                                                    @endif
                                                    <span>{{ $team['name'] }}</span>
                                                    @if ($isSelesai || $isBerlangsung)
                                                        <span
                                                            class="rounded-full bg-black/15 px-1.5 py-0.5 text-[11px]">
                                                            {{ $team['score'] }}
                                                        </span>
                                                    @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div
                                        class="mt-3 flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-xs font-medium text-slate-600">
                                        <span class="h-2 w-2 rounded-full {{ $statusDot }}"></span>
                                        {{ $statusLomba }}
                                    </div>
                                </div>

                                <div
                                    class="flex flex-col items-center justify-center gap-1.5 bg-blue-700 px-4 py-4 text-center text-white">
                                    <p class="text-sm font-semibold">Mulai</p>
                                    <p
                                        class="inline-flex items-center gap-1.5 rounded-full border border-white/40 px-3 py-1 text-sm font-bold">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="h-4 w-4" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        {{ $waktuMulai ? \Carbon\Carbon::parse($waktuMulai)->format('H:i') : '--:--' }}
                                        WIB
                                    </p>
                                    <p
                                        class="flex items-center justify-center gap-1 text-[11px] leading-snug text-white/90">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="h-4 w-4 shrink-0"
                                            aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <span>{{ $lokasi }}</span>
                                    </p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @empty
            <div class="mt-8 rounded-2xl border border-slate-300 bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-base font-semibold text-slate-700">Belum ada jadwal pertandingan.</p>
                <p class="mt-1 text-sm text-slate-500">
                    Jadwal untuk cabang olahraga ini akan segera ditampilkan.
                </p>
            </div>
        @endforelse
    </main>

    <footer class="w-full bg-blue-700 py-10 text-white">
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
