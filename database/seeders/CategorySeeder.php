<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Software Development', 'icon' => 'bi-code-slash'],
            ['name' => 'Marketing & Sales', 'icon' => 'bi-megaphone'],
            ['name' => 'Finance & Accounting', 'icon' => 'bi-bank'],
            ['name' => 'Design & Creative', 'icon' => 'bi-palette'],
            ['name' => 'Customer Support', 'icon' => 'bi-headset'],
            ['name' => 'Health & Medical', 'icon' => 'bi-heart-pulse'],
            ['name' => 'Education & Training', 'icon' => 'bi-mortarboard'],
            ['name' => 'Human Resources', 'icon' => 'bi-people'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon']
            ]);
        }
    }
}
