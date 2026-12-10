<?php

namespace Tests\Unit;

use App\Models\Roles;
use App\Models\Transaksi;
use App\Models\Users;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ModelLabelTest extends TestCase
{
    #[DataProvider('statusLabelProvider')]
    public function test_label_status_mengembalikan_label_yang_sesuai(string $status, string $label): void
    {
        $transaksi = new Transaksi(['status' => $status]);

        $this->assertSame($label, $transaksi->labelStatus());
    }

    public static function statusLabelProvider(): array
    {
        return [
            'pending' => ['pending', 'Belum Bayar'],
            'lunas' => ['lunas', 'Lunas'],
            'selesai' => ['selesai', 'Selesai'],
            'batal' => ['batal', 'Batal'],
            'status tidak dikenal' => ['refund', 'refund'],
        ];
    }

    #[DataProvider('badgeStatusProvider')]
    public function test_badge_status_mengembalikan_kelas_yang_sesuai(string $status, string $badge): void
    {
        $transaksi = new Transaksi(['status' => $status]);

        $this->assertSame($badge, $transaksi->badgeStatus());
    }

    public static function badgeStatusProvider(): array
    {
        return [
            'pending' => ['pending', 'bg-amber-100 text-amber-700'],
            'lunas' => ['lunas', 'bg-emerald-100 text-emerald-700'],
            'selesai' => ['selesai', 'bg-sky-100 text-sky-700'],
            'batal' => ['batal', 'bg-rose-100 text-rose-700'],
            'status tidak dikenal' => ['refund', 'bg-ink-100 text-ink-600'],
        ];
    }

    public function test_nama_role_mengambil_nama_dari_relasi_roles(): void
    {
        $user = new Users();
        $user->setRelation('roles', new Roles(['nama' => 'pemilik']));

        $this->assertSame('pemilik', $user->namaRole());
    }

    public function test_nama_role_fallback_ke_user(): void
    {
        $user = new Users();
        $user->setRelation('roles', null);

        $this->assertSame('user', $user->namaRole());
    }
}
