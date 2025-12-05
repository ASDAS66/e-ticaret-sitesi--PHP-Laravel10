<?php

namespace Database\Seeders;
use App\Models\About;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run():void
    {
        About::create([
            'name'=> 'Bulgiyy E-ticaret',
            'content'=> 'Hakkımızda yazısı burada',
            'text_1_icon'=>'icon-truck',
            'text_1'=>'ücretsiz Kargo',
            'text_1_content'=>'350 TL ve üzeri alışverişlerinizde kargo ücretsiz',
            'text_2_icon' => 'icon-refresh2',
            'text_2'=>'Kolay iade',
            'text_2_content'=>'Kargolarınızı 15 gün içerisinde ücretsiz iade edebilirsiniz.',
            'text_3_icon'=>'icon-help',
            'text_3'=>'Bize ulaşın',
            'text_3_content'=>'850 392 88 88',
        ]);
    }
}
