<?php

namespace Database\Seeders;
use Database\Factories\ProductFactory;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
class DatabaseSeeder extends Seeder
{
    public function run():void
    {


        $this->call([
            SliderSeeder::class,
            CategorySeeder::class,
            AboutSeeder::class,
            SiteSettingSeeder::class,
            ProductSeeder::class,
        ]);

        Product::factory()->count(50)->create();
        //$this->call(ProductSeeder::class);
    }


}
