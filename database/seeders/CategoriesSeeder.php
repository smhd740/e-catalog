<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'image' => 'https://picsum.photos/200/300',
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'image' => 'https://picsum.photos/200/300',
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'image' => 'https://picsum.photos/200/300',
            ],
            [
                'name' => 'Sports & Outdoors',
                'slug' => 'sports-outdoors',
                'image' => 'https://picsum.photos/200/300',
            ],
            [
                'name' => 'Health & Beauty',
                'slug' => 'health-beauty',
                'image' => 'https://picsum.photos/200/300',
            ],
        ];
        // DB::table('categories')->insert($categories);
        foreach($categories as $category){
            Category::firstOrCreate($category);
        }
    }
}
