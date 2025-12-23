<?php


namespace Database\Seeders;

use App\Models\Etapa;
use Illuminate\Database\Seeder;

class EtapaSeeder extends Seeder
{
    public function run(): void
    {
        Etapa::create([
            'nombre' => 'Etapa Inicial',
            'descripcion' => 'Descripción de la etapa',
            'orden' => 1,
            'estado' => 'activa',
        ]);
    }
}
