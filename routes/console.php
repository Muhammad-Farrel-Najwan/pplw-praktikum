<?php

use App\Models\Transaksi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function (): void {
    $kedaluwarsa = Transaksi::query()
        ->where('status', 'pending')
        ->whereNotNull('kedaluwarsa_pada')
        ->where('kedaluwarsa_pada', '<=', now())
        ->get();

    foreach ($kedaluwarsa as $transaksi) {
        $transaksi->detail()->delete();
        $transaksi->update(['status' => 'batal']);
    }
})->everyMinute();

Schedule::call(function (): void {
    $transaksi = Transaksi::query()
        ->where('status', 'lunas')
        ->where('tanggal_main', '<=', today())
        ->get();

    foreach ($transaksi as $item) {
        $selesai = Carbon::parse($item->tanggal_main->toDateString().' '.$item->jam_selesai);

        if ($selesai->isPast()) {
            $item->update(['status' => 'selesai']);
        }
    }
})->everyMinute();
