<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontrak;
use Carbon\Carbon;

class KreditController extends Controller
{
    // 👉 Method untuk soal nomor 1
    public function jadwalAngsuran($kontrak_no)
    {
        $kontrak = Kontrak::with('jadwalAngsurans')->where('kontrak_no', $kontrak_no)->first();

        if (!$kontrak) {
            return view('jadwal', [
                'kontrak' => null,
            ]);
        }

        return view('jadwal', [
            'kontrak' => $kontrak,
        ]);
    }

    // 👉 Method untuk soal nomor 2
    public function totalAngsuranJatuhTempo($tanggal)
    {
        $kontrak = Kontrak::with(['jadwalAngsurans' => function($q) use ($tanggal) {
            $q->where('tanggal_jatuh_tempo', '<=', $tanggal);
        }])->where('client_name', 'SUGUS')->first();

        if (!$kontrak) {
            return view('angsuran', [
                'kontrak' => null,
                'total' => 0,
                'tanggal' => $tanggal
            ]);
        }

        $total = $kontrak->jadwalAngsurans->sum('angsuran_per_bulan');

        return view('angsuran', [
            'kontrak' => $kontrak,
            'total' => $total,
            'tanggal' => $tanggal
        ]);
    }

    public function hitungDenda($tanggal)
    {
        $batas = Carbon::parse($tanggal);
        $kontrak = Kontrak::with('jadwalAngsurans')->where('client_name', 'SUGUS')->first();

        if (!$kontrak) {
            return view('denda', ['data' => [], 'tanggal' => $tanggal]);
        }

        $data = [];

        foreach ($kontrak->jadwalAngsurans as $item) {
            $jatuhTempo = Carbon::parse($item->tanggal_jatuh_tempo);

            // Angsuran Juni ke atas, belum dibayar sampai 14 Agustus
            if ($jatuhTempo->lt($batas) && $jatuhTempo->gt(Carbon::create(2024, 5, 31))) {
                $hariTelat = $jatuhTempo->diffInDays($batas);
                $denda = $item->angsuran_per_bulan * 0.001 * $hariTelat;

                $data[] = [
                    'kontrak_no' => $kontrak->kontrak_no,
                    'client_name' => $kontrak->client_name,
                    'angsuran_ke' => $item->angsuran_ke,
                    'hari_telat' => $hariTelat,
                    'denda' => $denda,
                ];
            }
        }

        return view('denda', compact('data', 'tanggal'));
    }


    // 👉 Method tambahan untuk simulasi (versi interaktif)
    public function simulasi(Request $request)
    {
        $otr = $request->input('otr', 240000000);
        $dpPersen = $request->input('dp', 20);
        $jangka = $request->input('jangka', 12);

        $dp = $otr * ($dpPersen / 100);
        $pokok = $otr - $dp;

        $bunga = $jangka <= 12 ? 0.12 : ($jangka <= 24 ? 0.14 : 0.165);
        $totalUtang = $pokok + ($pokok * $bunga);
        $angsuran = round($totalUtang / $jangka);

        $jadwal = [];
        $start = \Carbon\Carbon::create(2024, 1, 25);
        for ($i = 1; $i <= $jangka; $i++) {
            $jatuhTempo = $start->copy()->addMonths($i - 1)->format('Y-m-d');
            $jadwal[] = [
                'ke' => $i,
                'nominal' => $angsuran,
                'tanggal' => $jatuhTempo,
            ];
        }

        return view('jadwal', compact('otr', 'angsuran', 'jadwal'));
    }
}
