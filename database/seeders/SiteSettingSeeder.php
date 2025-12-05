<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::create([
            'name' => 'adres',
            'data' => 'ADRES BİLGİLERİ BURADA',
        ]);

        SiteSetting::create([
            'name' => 'phone',
            'data' => '850 392 88 89',
        ]);
        SiteSetting::create([
            'name' => 'mail',
            'data' => 'test@domain.com',
        ]);
        SiteSetting::create([
            'name' => 'harita',
            'data' => null,
        ]);
    }
}
