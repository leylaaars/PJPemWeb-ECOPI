<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Kota Malang
            ['wilayah' => 'Kota Malang', 'kecamatan' => 'Klojen'],
            ['wilayah' => 'Kota Malang', 'kecamatan' => 'Blimbing'],
            ['wilayah' => 'Kota Malang', 'kecamatan' => 'Kedungkandang'],
            ['wilayah' => 'Kota Malang', 'kecamatan' => 'Sukun'],
            ['wilayah' => 'Kota Malang', 'kecamatan' => 'Lowokwaru'],

            // Kabupaten Malang
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Ampelgading'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Bantur'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Bululawang'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Dampit'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Dau'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Donomulyo'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Gedangan'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Gondanglegi'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Jabung'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Kalipare'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Karangploso'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Kasembon'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Kepanjen'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Kromengan'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Lawang'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Ngajum'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Ngantang'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Pagak'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Pagelaran'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Pakis'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Pakisaji'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Poncokusumo'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Pujon'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Singosari'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Sumbermanjing Wetan'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Sumberpucung'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Tirtoyudo'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Tumpang'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Turen'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Wagir'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Wajak'],
            ['wilayah' => 'Kabupaten Malang', 'kecamatan' => 'Wonosari'],
        ];

        foreach ($locations as $loc) {
            DB::table('locations')->insertOrIgnore([
                'wilayah'    => $loc['wilayah'],
                'kecamatan'  => $loc['kecamatan'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}