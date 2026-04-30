<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nombre' => 'Hidratantes',
                'descripcion' => 'Cremas y productos para hidratar la piel'
            ],
            [
                'nombre' => 'Limpiadores',
                'descripcion' => 'Productos de limpieza facial'
            ],
            [
                'nombre' => 'Maquillaje',
                'descripcion' => 'Productos de maquillaje para el rostro'
            ],
            [
                'nombre' => 'Serums',
                'descripcion' => 'Serums y tratamientos faciales'
            ],
            [
                'nombre' => 'Mascarillas',
                'descripcion' => 'Mascarillas faciales de todo tipo'
            ],
            [
                'nombre' => 'Contorno de Ojos',
                'descripcion' => 'Productos especiales para el contorno de ojos'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Categorías creadas exitosamente.');
    }
}
