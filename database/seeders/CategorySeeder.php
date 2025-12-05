<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;



use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run():void
    {
        // Erkek kategorisi ve alt kategoriler
        $erkek = Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Erkek',
            //'slug' => Str::slug('Erkek'),
            'content' => 'Erkek giyim',
            'cat_ust' => null,
            'status' => '1',
        ]);

        Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Erkek kazak',
            //'slug' => Str::slug('Erkek kazak'),
            'content' => 'Erkek kazaklar',
            'cat_ust' => $erkek->id,
            'status' => '1',
        ]);

        Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Erkek pantolon',
            //'slug' => Str::slug('Erkek pantolon'),
            'content' => 'Erkek pantolonlar',
            'cat_ust' => $erkek->id,
            'status' => '1',
        ]);

        // Kadın kategorisi ve alt kategoriler
        $kadin = Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Kadın',
            //'slug' => Str::slug('Kadın'),
            'content' => 'Kadın giyim',
            'cat_ust' => null,
            'status' => '1',
        ]);

        Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Kadın çanta',
            //'slug' => Str::slug('Kadın çanta'),
            'cat_ust' => $kadin->id,
            'content' => 'Kadın çantalar',
            'status' => '1',
        ]);

        Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Kadın pantolon',
            //'slug' => Str::slug('Kadın pantolon'),
            'cat_ust' => $kadin->id,
            'content' => 'Kadın pantolonları',
            'status' => '1',
        ]);

        // Çocuk kategorisi ve alt kategoriler
        $cocuk = Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Çocuk',
            //'slug' => Str::slug('Çocuk'),
            'cat_ust' => null,
            'content' => 'Çocuk giyim',
            'status' => '1',
        ]);

        Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Çocuk oyuncaklar',
           // 'slug' => Str::slug('Çocuk oyuncaklar'),
            'cat_ust' => $cocuk->id,
            'content' => 'Çocuk oyuncaklar',
            'status' => '1',
        ]);

        Category::create([
            'image' => null,
            'thumbnail' => null,
            'name' => 'Çocuk pantolonlar',
            //'slug' => Str::slug('Çocuk pantolonlar'),
            'cat_ust' => $cocuk->id,
            'content' => 'Çocuk pantolonlar',
            'status' => '1',
        ]);
    }
}
