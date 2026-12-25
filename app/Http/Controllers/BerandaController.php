<?php

namespace App\Http\Controllers;

use App\Models\CabangLomba;
use App\Models\Klasemen;
use App\Models\Pertandingan;
use App\Models\RekamanDanDokumentasi;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cabangId = $request->query('cabang_id');

        $cabangList = CabangLomba::query()
            ->orderBy('nama_cabang')
            ->get();

        $klasemen = Klasemen::query()
            ->with('timPeserta')
            ->orderByDesc('emas')
            ->orderByDesc('perak')
            ->orderByDesc('perunggu')
            ->get();

        $cabang = $cabangId ? CabangLomba::find($cabangId) : null;

        $pertandinganList = Pertandingan::query()
            ->with(['cabangLomba', 'timA', 'timB'])
            ->when($cabangId, fn ($query) => $query->where('cabang_id', $cabangId))
            ->orderBy('tanggal_tanding')
            ->orderBy('id')
            ->get();

        $scheduleDays = $this->buildScheduleDays($pertandinganList);

        $dokumentasiList = RekamanDanDokumentasi::query()
            ->with(['cabangLomba', 'pertandingan'])
            ->when($cabangId, fn ($query) => $query->where('cabang_id', $cabangId))
            ->latest('tanggal_media')
            ->latest('id')
            ->get();

        $dukunganList = session()->get('dukungan_list', []);

        return view('beranda', [
            'cabangId' => $cabangId,
            'cabang' => $cabang,
            'cabangList' => $cabangList,
            'klasemen' => $klasemen,
            'pertandinganList' => $pertandinganList,
            'scheduleDays' => $scheduleDays,
            'totalMatches' => $pertandinganList->count(),
            'dokumentasiList' => $dokumentasiList,
            'dukunganList' => $dukunganList,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function about()
    {
        $cabangList = CabangLomba::query()
            ->orderBy('nama_cabang')
            ->get();

        return view('about', [
            'cabangList' => $cabangList,
        ]);
    }
    public function klasemen()
    {
        $klasemen = Klasemen::query()
            ->with('timPeserta')
            ->orderByDesc('emas')
            ->orderByDesc('perak')
            ->orderByDesc('perunggu')
            ->get();

        return view('klasemen', [
            'klasemen' => $klasemen,
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function storeComment(Request $request)
    {
        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $list = session()->get('dukungan_list', []);
        array_unshift($list, [
            'author_name' => trim($validated['author_name']),
            'message' => trim($validated['message']),
            'waktu' => now()->format('d/m/Y H:i'),
        ]);

        session()->put('dukungan_list', $list);

        return redirect()->route('beranda')->with('status', 'Dukungan terkirim.');
    }

    /**
     * Display the specified resource.
     */
    public function schedule(CabangLomba $cabang)
    {
        $matches = Pertandingan::query()
            ->with(['cabangLomba', 'timA', 'timB'])
            ->where('cabang_id', $cabang->id)
            ->orderBy('tanggal_tanding')
            ->orderBy('id')
            ->get();

        return view('schedule', [
            'cabang' => $cabang,
            'scheduleDays' => $this->buildScheduleDays($matches),
            'totalMatches' => $matches->count(),
        ]);
    }

    private function buildScheduleDays($matches)
    {
        return $matches
            ->groupBy(function ($match) {
                return $match->tanggal_tanding?->format('Y-m-d') ?? 'tanpa-tanggal';
            })
            ->map(function ($group, $key) {
                $label = $key === 'tanpa-tanggal'
                    ? 'Jadwal Menyusul'
                    : \Carbon\Carbon::parse($key)->locale('id')->translatedFormat('l, d F Y');

                return [
                    'label' => ucfirst($label),
                    'matches' => $group,
                ];
            })
            ->values();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
