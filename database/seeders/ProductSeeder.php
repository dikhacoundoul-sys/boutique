<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Crème mains',
                'slug' => 'creme-mains',
                'category' => 'Mains',
                'image' => 'images/products/images.jpeg',
            ],
            [
                'name' => 'Lip Serum',
                'slug' => 'lip-serum',
                'category' => 'Lèvres',
                'image' => 'images/products/levre.jpg',
            ],
            [
                'name' => 'Crème hydratante',
                'slug' => 'creme-hydratante',
                'category' => 'Soins',
                'image' => 'images/products/a.jpeg',
            ],
            [
                'name' => 'Crème douceur',
                'slug' => 'creme-douceur',
                'category' => 'Soins',
                'image' => 'images/products/b.jpeg',
            ],
            [
                'name' => 'Crème nourrissante',
                'slug' => 'creme-nourrissante',
                'category' => 'Soins',
                'image' => 'images/products/c.jpeg',
            ],
            [
                'name' => 'Crème réparatrice',
                'slug' => 'creme-reparatrice',
                'category' => 'Soins',
                'image' => 'images/products/d.jpeg',
            ],
            [
                'name' => 'Crème hydratante rose',
                'slug' => 'creme-hydratante-rose',
                'category' => 'Soins',
                'image' => 'images/products/e.jpeg',
            ],
            [
                'name' => 'Crème Pied',
                'slug' => 'creme-pied',
                'category' => 'Pieds',
                'image' => 'images/products/f.jpeg',
            ],
            [
                'name' => 'Crème Pied',
                'slug' => 'creme-pied-2',
                'category' => 'Pieds',
                'image' => 'images/products/creme.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'description' => 'Découvrez ce produit Dija Beauty et prenez soin de vous au quotidien.',
                    'price' => 1000,
                    'image' => $product['image'],
                    'stock' => 10,
                    'is_active' => true,
                ]
            );
        }
    }
}
