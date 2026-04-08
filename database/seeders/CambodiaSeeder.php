<?php

namespace Phumtech\CambodiaSeeder\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CambodiaSeeder extends Seeder
{
    public function run()
    {
        $publishedPath = database_path('data/cambodia');
        $packagePath = __DIR__ . '/../data';
        $base = is_dir($publishedPath) ? $publishedPath : $packagePath;

        $provinceMap = [];
        $districtMap = [];

        // ======================
        // Helpers
        // ======================
        $csv = function ($file) {
            if (!file_exists($file)) return [];

            $data = [];
            if (($h = fopen($file, 'r')) !== false) {
                $header = fgetcsv($h);

                while (($row = fgetcsv($h)) !== false) {
                    $data[] = array_combine($header, $row);
                }
                fclose($h);
            }

            return $data;
        };

        $clean = fn($v) => trim($v ?? '');

        // ======================
        // PROVINCES
        // ======================
        $order = 1;

        foreach ($csv("$base/provinces_by_sheet.csv") as $row) {

            $nameEn = $clean($row['name_en'] ?? $row['sheet'] ?? '');
            $nameKh = $clean($row['name_kh'] ?? '');

            if (!$nameEn) continue;

            $id = DB::table('provinces')->insertGetId([
                'name_kh' => $nameKh ?: null,
                'name_en' => $nameEn ?: null,
                'orderby' => $order++, // ✅ increment
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $provinceMap[$nameEn] = $id;
        }

        // ======================
        // DISTRICTS
        // ======================
        $order = 1;

        foreach ($csv("$base/districts_by_sheet.csv") as $row) {

            $nameEn = $clean($row['name_en'] ?? '');
            $nameKh = $clean($row['name_kh'] ?? '');
            $provName = $clean($row['province_en'] ?? '');

            if (!$nameEn || !$provName) continue;

            $provinceId = $provinceMap[$provName] ?? null;

            if (!$provinceId) {
                dump("Missing province for district: $nameEn");
                continue;
            }

            $districtId = DB::table('districts')->insertGetId([
                'province_id' => $provinceId,
                'name_kh' => $nameKh ?: null,
                'name_en' => $nameEn ?: null,
                'orderby' => $order++, // ✅ increment
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $districtCode = preg_replace('/\D/', '', $clean($row['code'] ?? ''));
            if ($districtCode) {
                $districtMap[$districtCode] = $districtId;
            }
        }

        // ======================
        // COMMUNES
        // ======================
        $order = 1;

        foreach ($csv("$base/communes_by_sheet.csv") as $row) {

            $nameEn = $clean($row['name_en'] ?? '');
            $nameKh = $clean($row['name_kh'] ?? '');

            $districtCode = preg_replace('/\D/', '', $clean($row['district_code'] ?? ''));
            $districtId = $districtMap[$districtCode] ?? null;

            if (!$districtId) {
                dump("Missing district for commune: $nameEn");
                continue;
            }

            DB::table('communes')->insert([
                'district_id' => $districtId,
                'name_kh' => $nameKh ?: null,
                'name_en' => $nameEn ?: null,
                'orderby' => $order++, // ✅ increment
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Cambodia location data seeded successfully!');
    }
}