<?php

namespace Database\Seeders;

use App\Models\Comunicado;
use App\Models\User;
use App\Models\Convocatoria;
use App\Models\Documento;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ComunicadoSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_ES');

        $usuarios = User::all();
        $convocatorias = Convocatoria::all();

        if ($usuarios->isEmpty()) {
            $this->command->warn('⚠️ No hay usuarios. Seeder cancelado.');
            return;
        }

        $this->command->info('🚀 Creando comunicados...');

        foreach (range(1, 5) as $i) {

            $usuario = $usuarios->random();
            $convocatoria = $convocatorias->random();

            $comunicado = Comunicado::create([
                'titulo'             => "Comunicado de prueba {$i}",
                'contenido'          => $faker->paragraphs(3, true),
                'resumen'            => $faker->sentence(12),
                'categoria'          => $faker->randomElement(['general', 'anuncio']),
                'fecha_publicacion'  => $faker->dateTimeBetween('-1 month', '+1 month'),
                'estado'             => 'publicado',
                'destacado'          => $faker->boolean(20),
                'prioridad'          => rand(0, 5),
                'vistas'             => rand(0, 300),
                'tags'               => [$faker->word(), $faker->word()],
                'user_id'            => $usuario->id,
                'convocatoria_id'    => $convocatoria?->id,
            ]);

            // 📎 Documento opcional
            if ($faker->boolean(50)) {
                Documento::create([
                    'nombre'             => "Documento Comunicado {$i}",
                    'nombre_original'    => "documento_{$i}.pdf",
                    'ruta'               => "documentos/comunicados/documento_{$i}.pdf",
                    'tipo'               => 'pdf',
                    'mime_type'          => 'application/pdf',
                    'extension'          => 'pdf',
                    'tamanio'            => rand(100_000, 5_000_000),
                    'descripcion'        => 'Documento adjunto al comunicado',
                    'documentable_id'    => $comunicado->id,
                    'documentable_type'  => Comunicado::class,
                    'categoria'          => 'adjunto',
                    'user_id'            => $usuario->id,
                ]);
            }

            $this->command->info("✅ Comunicado {$i} creado");
        }

        $this->command->info('🎉 Comunicados creados correctamente');
    }
}
