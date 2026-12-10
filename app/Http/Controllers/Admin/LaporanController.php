<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $dari = $request->date('dari') ?? now()->startOfMonth();
        $sampai = $request->date('sampai') ?? now()->endOfMonth();

        if ($dari->greaterThan($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $rentang = [$dari->toDateString(), $sampai->toDateString()];

        $ringkasan = DB::table('transaksi')
            ->whereIn('status', ['lunas', 'selesai'])
            ->whereBetween('tanggal_main', $rentang)
            ->selectRaw('COUNT(*) as jumlah, COALESCE(SUM(total_harga), 0) as pendapatan, COALESCE(AVG(total_harga), 0) as rata_rata')
            ->first();

        $perVenue = DB::table('detail_transaksi as d')
            ->join('transaksi as t', 't.id', '=', 'd.transaksi_id')
            ->join('lapangan as l', 'l.id', '=', 'd.lapangan_id')
            ->join('venue as v', 'v.id', '=', 'l.venue_id')
            ->whereIn('t.status', ['lunas', 'selesai'])
            ->whereBetween('d.tanggal_main', $rentang)
            ->groupBy('v.id', 'v.nama')
            ->selectRaw('v.nama as venue, COUNT(DISTINCT t.id) as jumlah_transaksi, SUM(d.subtotal) as pendapatan')
            ->orderByDesc('pendapatan')
            ->get();

        $perJenis = DB::table('detail_transaksi as d')
            ->join('transaksi as t', 't.id', '=', 'd.transaksi_id')
            ->join('lapangan as l', 'l.id', '=', 'd.lapangan_id')
            ->join('jenis_lapangan as j', 'j.id', '=', 'l.jenis_lapangan_id')
            ->whereIn('t.status', ['lunas', 'selesai'])
            ->whereBetween('d.tanggal_main', $rentang)
            ->groupBy('j.id', 'j.nama')
            ->selectRaw('j.nama as jenis, COUNT(DISTINCT t.id) as jumlah_transaksi, SUM(d.subtotal) as pendapatan')
            ->orderByDesc('pendapatan')
            ->get();

        $perBulan = DB::table('transaksi')
            ->whereIn('status', ['lunas', 'selesai'])
            ->whereBetween('tanggal_main', $rentang)
            ->groupByRaw("to_char(tanggal_main, 'YYYY-MM')")
            ->selectRaw("to_char(tanggal_main, 'YYYY-MM') as bulan, COUNT(*) as jumlah, SUM(total_harga) as pendapatan")
            ->orderBy('bulan')
            ->get();

        return view('admin.laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $ringkasan,
            'perVenue' => $perVenue,
            'perJenis' => $perJenis,
            'perBulan' => $perBulan,
        ]);
    }
}
