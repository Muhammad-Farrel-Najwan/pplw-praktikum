<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        /** @var array<string, array<int, string>> $regions */
        $regions = [
            'Aceh' => ['Banda Aceh', 'Lhokseumawe', 'Langsa', 'Sabang'],
            'Sumatera Utara' => ['Medan', 'Binjai', 'Pematangsiantar', 'Deli Serdang'],
            'Sumatera Barat' => ['Padang', 'Bukittinggi', 'Payakumbuh', 'Solok'],
            'Riau' => ['Pekanbaru', 'Dumai', 'Kampar', 'Siak'],
            'Jambi' => ['Jambi', 'Sungai Penuh', 'Muaro Jambi'],
            'Sumatera Selatan' => ['Palembang', 'Prabumulih', 'Lubuklinggau', 'Banyuasin'],
            'Bengkulu' => ['Bengkulu', 'Curup', 'Rejang Lebong'],
            'Lampung' => ['Bandar Lampung', 'Metro', 'Lampung Selatan'],
            'Kepulauan Bangka Belitung' => ['Pangkalpinang', 'Belitung', 'Bangka'],
            'Kepulauan Riau' => ['Batam', 'Tanjungpinang', 'Bintan'],
            'DKI Jakarta' => ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara'],
            'Jawa Barat' => ['Bandung', 'Bekasi', 'Depok', 'Bogor', 'Cimahi'],
            'Jawa Tengah' => ['Semarang', 'Surakarta', 'Magelang', 'Salatiga', 'Klaten'],
            'DI Yogyakarta' => ['Yogyakarta', 'Sleman', 'Bantul', 'Gunungkidul', 'Kulon Progo'],
            'Jawa Timur' => ['Surabaya', 'Malang', 'Kediri', 'Sidoarjo', 'Gresik'],
            'Banten' => ['Serang', 'Tangerang', 'Tangerang Selatan', 'Cilegon'],
            'Bali' => ['Denpasar', 'Badung', 'Gianyar', 'Tabanan'],
            'Nusa Tenggara Barat' => ['Mataram', 'Bima', 'Lombok Barat'],
            'Nusa Tenggara Timur' => ['Kupang', 'Ende', 'Maumere'],
            'Kalimantan Barat' => ['Pontianak', 'Singkawang', 'Kubu Raya'],
            'Kalimantan Tengah' => ['Palangka Raya', 'Sampit', 'Pangkalan Bun'],
            'Kalimantan Selatan' => ['Banjarmasin', 'Banjarbaru', 'Martapura'],
            'Kalimantan Timur' => ['Samarinda', 'Balikpapan', 'Bontang'],
            'Kalimantan Utara' => ['Tanjung Selor', 'Tarakan', 'Nunukan'],
            'Sulawesi Utara' => ['Manado', 'Bitung', 'Tomohon'],
            'Sulawesi Tengah' => ['Palu', 'Luwuk', 'Poso'],
            'Sulawesi Selatan' => ['Makassar', 'Parepare', 'Palopo', 'Gowa'],
            'Sulawesi Tenggara' => ['Kendari', 'Baubau', 'Kolaka'],
            'Gorontalo' => ['Gorontalo', 'Limboto'],
            'Sulawesi Barat' => ['Mamuju', 'Polewali Mandar'],
            'Maluku' => ['Ambon', 'Tual', 'Masohi'],
            'Maluku Utara' => ['Sofifi', 'Ternate', 'Tidore'],
            'Papua' => ['Jayapura', 'Merauke', 'Biak'],
            'Papua Barat' => ['Manokwari', 'Fakfak', 'Kaimana'],
            'Papua Barat Daya' => ['Sorong', 'Sorong Selatan', 'Raja Ampat'],
            'Papua Tengah' => ['Nabire', 'Timika', 'Mimika'],
            'Papua Pegunungan' => ['Wamena', 'Jayawijaya', 'Lanny Jaya'],
            'Papua Selatan' => ['Merauke', 'Boven Digoel', 'Mappi'],
        ];

        foreach ($regions as $provinceName => $cities) {
            $province = Province::updateOrCreate(['name' => $provinceName]);

            foreach ($cities as $cityName) {
                $province->cities()->updateOrCreate(
                    ['name' => $cityName],
                    ['type' => str_starts_with($cityName, 'Kota ') ? 'Kota' : 'Kota/Kabupaten'],
                );
            }
        }
    }
}
