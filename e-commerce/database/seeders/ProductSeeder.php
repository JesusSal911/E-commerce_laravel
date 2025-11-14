<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // Hogar Sostenible
            [
                'name' => 'Bolsas Reutilizables de Algodón Orgánico',
                'description' => 'Set de 3 bolsas reutilizables hechas 100% de algodón orgánico. Perfectas para hacer compras sin generar residuos plásticos.',
                'price' => 45.00,
                'stock' => 50,
                'category' => 'Hogar Sostenible',
                'is_featured' => true,
            ],
            [
                'name' => 'Velas de Soja Aromáticas',
                'description' => 'Velas hechas con cera de soja natural y aceites esenciales. Sin parafina ni tóxicos.',
                'price' => 35.00,
                'stock' => 30,
                'category' => 'Hogar Sostenible',
                'is_featured' => false,
            ],
            [
                'name' => 'Utensilios de Cocina de Bambú',
                'description' => 'Set completo de utensilios de cocina fabricados con bambú sostenible. Incluye espátulas, cucharas y pinzas.',
                'price' => 89.00,
                'stock' => 25,
                'category' => 'Hogar Sostenible',
                'is_featured' => true,
            ],
            
            // Moda Ética
            [
                'name' => 'Camiseta de Algodón Orgánico',
                'description' => 'Camiseta unisex fabricada con algodón orgánico certificado. Comercio justo y producción ética.',
                'price' => 65.00,
                'stock' => 100,
                'category' => 'Moda Ética',
                'is_featured' => true,
            ],
            [
                'name' => 'Zapatillas Veganas Recicladas',
                'description' => 'Zapatillas deportivas hechas con materiales reciclados y veganos. Cómodas y eco-friendly.',
                'price' => 159.00,
                'stock' => 40,
                'category' => 'Moda Ética',
                'is_featured' => true,
            ],
            
            // Cuidado Personal
            [
                'name' => 'Champú Sólido Natural',
                'description' => 'Champú sólido sin sulfatos ni parabenos. Equivalente a 3 botellas de champú líquido.',
                'price' => 38.00,
                'stock' => 60,
                'category' => 'Cuidado Personal',
                'is_featured' => false,
            ],
            [
                'name' => 'Desodorante Natural de Coco',
                'description' => 'Desodorante natural a base de aceite de coco y bicarbonato. Sin aluminio.',
                'price' => 28.00,
                'stock' => 75,
                'category' => 'Cuidado Personal',
                'is_featured' => false,
            ],
            [
                'name' => 'Cepillo de Dientes de Bambú',
                'description' => 'Pack de 4 cepillos de dientes biodegradables de bambú. Cerdas de carbón activado.',
                'price' => 32.00,
                'stock' => 90,
                'category' => 'Cuidado Personal',
                'is_featured' => true,
            ],
            
            // Alimentos Orgánicos
            [
                'name' => 'Café Orgánico Comercio Justo',
                'description' => 'Café 100% arábica orgánico de comercio justo. Tostado artesanal. 500g.',
                'price' => 48.00,
                'stock' => 45,
                'category' => 'Alimentos Orgánicos',
                'is_featured' => true,
            ],
            [
                'name' => 'Miel Orgánica Pura',
                'description' => 'Miel orgánica certificada de apicultura sostenible. 350g.',
                'price' => 42.00,
                'stock' => 35,
                'category' => 'Alimentos Orgánicos',
                'is_featured' => false,
            ],
            
            // Jardín y Exterior
            [
                'name' => 'Kit de Huerto Urbano',
                'description' => 'Kit completo para iniciar tu huerto en casa. Incluye semillas orgánicas, macetas biodegradables y tierra.',
                'price' => 95.00,
                'stock' => 20,
                'category' => 'Jardín y Exterior',
                'is_featured' => true,
            ],
            
            // Tecnología Verde
            [
                'name' => 'Cargador Solar Portátil',
                'description' => 'Cargador solar de 20W para dispositivos móviles. Perfecto para viajes y camping.',
                'price' => 189.00,
                'stock' => 15,
                'category' => 'Tecnología Verde',
                'is_featured' => true,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category'])->first();
            
            $product = Product::create([
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'stock' => $productData['stock'],
                'sku' => 'ECO-' . strtoupper(Str::random(8)),
                'category_id' => $category->id,
                'is_active' => true,
                'is_featured' => $productData['is_featured'],
                'is_eco_friendly' => true,
                'eco_certifications' => json_encode(['Certificación Orgánica', 'Comercio Justo']),
            ]);

            // Agregar imagen placeholder
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'https://via.placeholder.com/500x500/10b981/ffffff?text=' . urlencode($product->name),
                'is_primary' => true,
                'order' => 0,
            ]);
        }
    }
}