<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SitesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sites')->insert([
            [
                'site_code' => 'SITE-001',
                'name' => 'Campus – A',
                'city' => 'Breda',
                'country' => 'UK',
            ],
            [
                'site_code' => 'SITE-002',
                'name' => 'Residential Block – E',
                'city' => 'Den Haag',
                'country' => 'IT',
            ],
            [
                'site_code' => 'SITE-003',
                'name' => 'Industrial Lot – F',
                'city' => 'Utrecht',
                'country' => 'NL',
            ],
            [
                'site_code' => 'SITE-004',
                'name' => 'Residential Block – B',
                'city' => 'Groningen',
                'country' => 'BE',
            ],
            [
                'site_code' => 'SITE-005',
                'name' => 'Industrial Lot – A',
                'city' => 'Zwolle',
                'country' => 'UK',
            ],
            [
                'site_code' => 'SITE-006',
                'name' => 'Campus – F',
                'city' => 'Den Haag',
                'country' => 'DE',
            ],
            [
                'site_code' => 'SITE-007',
                'name' => 'Office Tower – C',
                'city' => 'Eindhoven',
                'country' => 'UK',
            ],
            [
                'site_code' => 'SITE-008',
                'name' => 'Residential Block – F',
                'city' => 'Utrecht',
                'country' => 'IT',
            ],
            [
                'site_code' => 'SITE-009',
                'name' => 'Residential Block – B',
                'city' => 'Breda',
                'country' => 'FR',
            ],
            [
                'site_code' => 'SITE-010',
                'name' => 'Industrial Lot – D',
                'city' => 'Zwolle',
                'country' => 'UK',
            ],
        ]);
    }
}
