<?php

namespace Database\Seeders;
use App\Models\Slider;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run():void
    {
        //slider tablosuna fake data oluşturuldu
        Slider::create([
            'image'=>'https://fakeimg.pl/250x100/',
            'name'=>'Slider1',
            'content'=>'BulGiyy\'e hoşgeldiniz',
            'link'=>'urunler',
            'status'=>'1'

        ]);
    }
}
