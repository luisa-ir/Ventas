<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Datos de Clientes
        DB::table('clientes')->insert([
            ['id' => 1, 'nif' => '12345678A', 'nombre' => 'Carlos Mendoza', 'direccion' => 'Av. Santander #10', 'ciudad' => 'Popayán', 'tfno' => '3111234567', 'created_at' => now()],
            ['id' => 2, 'nif' => '87654321B', 'nombre' => 'Diana Palechor', 'direccion' => 'Calle 5 #23-11', 'ciudad' => 'Cali', 'tfno' => '3129876543', 'created_at' => now()],
        ]);

        // Datos de Coches
        DB::table('coches')->insert([
            ['matricula' => 'ABC-123', 'marca' => 'Mazda', 'modelo' => 'Mazda 3', 'color' => 'Rojo', 'precio' => 85000000.00, 'cliente_id' => 1, 'created_at' => now()],
            ['matricula' => 'XYZ-789', 'marca' => 'Toyota', 'modelo' => 'Hilux', 'color' => 'Blanco', 'precio' => 140000000.00, 'cliente_id' => 1, 'created_at' => now()],
            ['matricula' => 'MNO-456', 'marca' => 'Renault', 'modelo' => 'Duster', 'color' => 'Gris', 'precio' => 72000000.00, 'cliente_id' => 2, 'created_at' => now()],
        ]);

        // Datos de Revisiones
        DB::table('revisiones')->insert([
            ['codigo' => 1, 'filtro' => 'Filtro de aire cambiado', 'aceite' => 'Sintético 10W-30', 'frenos' => 'Pastillas delanteras nuevas', 'coche_matricula' => 'ABC-123', 'created_at' => now()],
            ['codigo' => 2, 'filtro' => 'Filtro de cabina limpio', 'aceite' => 'Sintético 5W-30', 'frenos' => 'Revisión general de bandas', 'coche_matricula' => 'ABC-123', 'created_at' => now()],
            ['codigo' => 3, 'filtro' => 'Filtro de combustible nuevo', 'aceite' => 'Mineral 20W-50', 'frenos' => 'Buen estado', 'coche_matricula' => 'MNO-456', 'created_at' => now()],
        ]);
    }
}
