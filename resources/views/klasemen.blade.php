<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasemen</title>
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
                    class="rounded-lg bg-[#D9EAFF] px-3 py-1.5 font-medium text-blue-700">Klasemen</a>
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
                    class="menu-link rounded-lg bg-[#D9EAFF] px-3 py-2 font-medium text-blue-700">Klasemen</a>
                <a href="{{ route('about') }}"
                    class="menu-link rounded-lg px-3 py-2 font-medium text-[#85909B] transition hover:bg-[#D9EAFF] hover:text-blue-700">About</a>
                <a href="/admin"
                    class="menu-link mt-2 rounded-lg border border-slate-200 px-3 py-2 font-medium text-blue-700 transition hover:bg-[#D9EAFF]">Panel
                    Admin</a>
            </nav>
        </aside>
    </div>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        <section class="space-y-4">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="h-7 w-1 rounded-full bg-blue-600"></span>
                    <h1 class="text-2xl font-bold text-blue-700">Klasemen sementara</h1>
                </div>
                <p class="text-xs text-slate-600">
                    Peringkat otomatis mengikuti <strong class="text-slate-900">standar Olympic</strong>: emas &rarr;
                    perak &rarr; perunggu
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 shadow-sm">
                    <span
                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-300 font-bold text-black">1</span>
                    <strong class="text-slate-900">Emas</strong>
                    <span class="text-slate-500">Juara 1</span>
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 shadow-sm">
                    <span
                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-300 font-bold text-black">2</span>
                    <strong class="text-slate-900">Perak</strong>
                    <span class="text-slate-500">Juara 2</span>
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 shadow-sm">
                    <span
                        class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-orange-300 font-bold text-black">3</span>
                    <strong class="text-slate-900">Perunggu</strong>
                    <span class="text-slate-500">Juara 3</span>
                </span>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs text-slate-500">
                            <th class="w-14 px-4 py-3">#</th>
                            <th class="px-4 py-3">Unit kerja / Tim</th>
                            <th class="w-20 px-2 py-3 text-center">Emas</th>
                            <th class="w-20 px-2 py-3 text-center">Perak</th>
                            <th class="w-20 px-2 py-3 text-center">Perunggu</th>
                            <th class="w-20 px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($klasemen as $index => $row)
                            @php
                                $total = ($row->emas ?? 0) + ($row->perak ?? 0) + ($row->perunggu ?? 0);
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td
                                    class="border-l-4 {{ $total > 0 ? 'border-blue-600' : 'border-transparent' }} px-4 py-3 font-bold text-slate-900">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-4 py-3 font-bold uppercase text-slate-900">
                                    {{ $row->timPeserta->nama_tim_peserta ?? '-' }}
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-slate-900">
                                    {{ ($row->emas ?? 0) > 0 ? $row->emas : '-' }}
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-slate-900">
                                    {{ ($row->perak ?? 0) > 0 ? $row->perak : '-' }}
                                </td>
                                <td class="px-2 py-3 text-center font-semibold text-slate-900">
                                    {{ ($row->perunggu ?? 0) > 0 ? $row->perunggu : '-' }}
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-blue-700">
                                    {{ $total }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                    Belum ada data klasemen medali.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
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
