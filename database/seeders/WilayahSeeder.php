<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi provinsi, kota/kabupaten, dan kecamatan seluruh Indonesia
 * dari database/data/wilayah.csv (kode Kemendagri). Idempotent.
 */
class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('data/wilayah.csv');
        $now = now();
        $prov = $kota = $kec = [];

        $h = fopen($file, 'r');
        while (($r = fgetcsv($h, 0, ',', '"', '\\')) !== false) {
            [$kode, $nama] = $r;
            $lvl = substr_count($kode, '.') + 1;
            if ($lvl === 1) {
                $prov[$kode] = $nama;
            } elseif ($lvl === 2) {
                $kota[$kode] = $nama;
            } else {
                $kec[$kode] = $nama;
            }
        }
        fclose($h);

        DB::transaction(function () use ($prov, $kota, $kec, $now) {
            $rows = [];
            foreach ($prov as $nama) {
                $rows[] = ['nama' => $nama, 'created_at' => $now, 'updated_at' => $now];
            }
            DB::table('provinsi')->insertOrIgnore($rows);
            $provId = DB::table('provinsi')->pluck('id', 'nama');

            // Kota/kabupaten yang sudah ada dicocokkan berdasarkan nama, lalu
            // dipindahkan ke provinsi yang benar bila kode wilayahnya berubah
            // (mis. pemekaran provinsi Papua).
            $existingKota = DB::table('kota')->get(['id', 'nama', 'provinsi_id'])->keyBy('nama');
            $rows = [];
            foreach ($kota as $kode => $nama) {
                $provinsiId = $provId[$prov[explode('.', $kode)[0]]];
                $current = $existingKota->get($nama);

                if ($current) {
                    if ((int) $current->provinsi_id !== (int) $provinsiId) {
                        DB::table('kota')->where('id', $current->id)->update([
                            'provinsi_id' => $provinsiId,
                            'updated_at' => $now,
                        ]);
                    }

                    continue;
                }

                $rows[] = ['provinsi_id' => $provinsiId, 'nama' => $nama, 'created_at' => $now, 'updated_at' => $now];
            }
            foreach (array_chunk($rows, 500) as $c) {
                DB::table('kota')->insertOrIgnore($c);
            }
            $kotaId = [];
            foreach (DB::table('kota')->get(['id', 'provinsi_id', 'nama']) as $k) {
                $kotaId[$k->provinsi_id.'|'.$k->nama] = $k->id;
            }

            $rows = [];
            foreach ($kec as $kode => $nama) {
                [$p, $k] = explode('.', $kode);
                $key = $provId[$prov[$p]].'|'.$kota["$p.$k"];
                $rows[] = ['kota_id' => $kotaId[$key], 'nama' => $nama, 'created_at' => $now, 'updated_at' => $now];
            }
            foreach (array_chunk($rows, 1000) as $c) {
                DB::table('kecamatan')->insertOrIgnore($c);
            }
        });
    }
}
