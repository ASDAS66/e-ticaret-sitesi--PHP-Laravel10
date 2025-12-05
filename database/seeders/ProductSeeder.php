<?php

namespace Database\Seeders;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Factories\ProductFactory;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Product::create([
            'name'=> 'Urun 1',
            'image'=> 'images/shoe_1.jpg',
            'category_id'=> '1',
            'short_text'=> 'kısa bilgi',
            'price'=> '100',
            'size'=> 'Small',
            'color'=> 'beyaz',
            'qty'=> '10',
            'status'=> '1',
            'content'=> '<P>content 1 <P>',
        ]);
        Product::create([
            'name'=> 'Urun 2',
            'image'=> 'images/cloth_2.jpg',
            'category_id'=> '2',
            'short_text'=> 'kısa bilgi',
            'price'=> '100',
            'size'=> 'Small',
            'color'=> 'siyah',
            'qty'=> '10',
            'status'=> '1',
            'content'=> '<P>content 2 <P>',
        ]);
        Product::create([
            'name'=> 'Urun 3',
            'image'=> 'images/cloth_3.jpg',
            'category_id'=> '3',
            'short_text'=> 'kısa bilgi',
            'price'=> '100',
            'size'=> 'Large',
            'color'=> 'kırmızı',
            'qty'=> '10',
            'status'=> '1',
            'content'=> '<P>content 3 <P>',
        ]);

        Product::factory()->count(50)->create();
    }
}
