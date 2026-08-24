<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
             ['nombre' => 'Sartén de Hierro Fundido', 'descripcion' => 'Sartén 26cm apta para inducción y horno', 'precio' => 32.90, 'stock' => 18, 'categoria' => 'Cocina'],
            ['nombre' => 'Lámpara de Escritorio LED', 'descripcion' => 'Lámpara regulable con puerto USB integrado', 'precio' => 21.40, 'stock' => 27, 'categoria' => 'Hogar'],
            ['nombre' => 'Cuaderno Universitario', 'descripcion' => 'Cuaderno de 200 hojas cuadriculadas', 'precio' => 3.75, 'stock' => 120, 'categoria' => 'Papelería'],
            ['nombre' => 'Balón de Fútbol', 'descripcion' => 'Balón oficial talla 5 para cancha de pasto', 'precio' => 24.99, 'stock' => 40, 'categoria' => 'Deportes'],
            ['nombre' => 'Cargador Portátil 10000mAh', 'descripcion' => 'Power bank con carga rápida y dos puertos USB', 'precio' => 18.50, 'stock' => 33, 'categoria' => 'Electrónica'],
        ];

        foreach ($productos as $producto) {
            Product::create($producto);
        }
    }
}