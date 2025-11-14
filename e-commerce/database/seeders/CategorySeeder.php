<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Hogar Sostenible',
                'description' => 'Productos ecológicos para el hogar',
            ],
            [
                'name' => 'Moda Ética',
                'description' => 'Ropa y accesorios sostenibles',
            ],
            [
                'name' => 'Cuidado Personal',
                'description' => 'Productos naturales para el cuidado personal',
            ],
            [
                'name' => 'Alimentos Orgánicos',
                'description' => 'Alimentos certificados orgánicos',
            ],
            [
                'name' => 'Jardín y Exterior',
                'description' => 'Productos para jardinería sostenible',
            ],
            [
                'name' => 'Tecnología Verde',
                'description' => 'Dispositivos y accesorios eco-friendly',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }
    }
}