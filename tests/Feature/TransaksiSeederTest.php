<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TransaksiSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_transaksi_konsisten_dengan_waktu_status_dan_relasi(): void
    {
        $transaksi = Transaksi::query()
            ->with(['detail', 'pembayaran', 'rating', 'lapangan'])
            ->get();

        $this->assertCount(10, $transaksi);
        $this->assertSame(2, $transaksi->where('status', 'pending')->count());
        $this->assertSame(3, $transaksi->where('status', 'lunas')->count());
        $this->assertSame(3, $transaksi->where('status', 'selesai')->count());
        $this->assertSame(2, $transaksi->where('status', 'batal')->count());

        foreach ($transaksi as $item) {
            $mulai = Carbon::parse($item->tanggal_main->toDateString().' '.$item->jam_mulai);
            $selesai = Carbon::parse($item->tanggal_main->toDateString().' '.$item->jam_selesai);

            $this->assertSame($item->lapangan->harga_per_jam * $item->durasi_jam, $item->total_harga, $item->kode);

            if ($item->sumber === 'online') {
                $this->assertNotNull($item->user_id, $item->kode);
            } else {
                $this->assertNull($item->user_id, $item->kode);
            }

            if ($item->status === 'pending') {
                $this->assertTrue($mulai->isFuture(), $item->kode);

                if ($item->sumber === 'online') {
                    $this->assertNotNull($item->kedaluwarsa_pada, $item->kode);
                    $this->assertTrue($item->kedaluwarsa_pada->isFuture(), $item->kode);
                } else {
                    $this->assertNull($item->kedaluwarsa_pada, $item->kode);
                }

                $this->assertCount(0, $item->pembayaran, $item->kode);
            }

            if ($item->status === 'lunas') {
                $this->assertTrue($selesai->isFuture(), $item->kode);
                $this->assertCount(1, $item->pembayaran, $item->kode);
                $this->assertSame($item->total_harga, $item->pembayaran->first()->jumlah, $item->kode);
                $this->assertNull($item->rating, $item->kode);
            }

            if ($item->status === 'selesai') {
                $this->assertTrue($selesai->isPast(), $item->kode);
                $this->assertCount(1, $item->pembayaran, $item->kode);
                $this->assertSame($item->total_harga, $item->pembayaran->first()->jumlah, $item->kode);

                if ($item->sumber === 'online') {
                    $this->assertNotNull($item->rating, $item->kode);
                    $this->assertSame($item->lapangan_id, $item->rating->lapangan_id, $item->kode);
                    $this->assertSame($item->user_id, $item->rating->user_id, $item->kode);
                } else {
                    $this->assertNull($item->rating, $item->kode);
                }
            }

            if ($item->status === 'batal') {
                $this->assertCount(0, $item->detail, $item->kode);
                $this->assertCount(0, $item->pembayaran, $item->kode);
                $this->assertNull($item->rating, $item->kode);

                continue;
            }

            $this->assertSame($item->total_harga, $item->detail->sum('subtotal'), $item->kode);
        }
    }
}
