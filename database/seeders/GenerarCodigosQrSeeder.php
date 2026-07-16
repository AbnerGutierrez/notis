<?php

namespace Database\Seeders;

use App\Models\Alumno;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GenerarCodigosQrSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Alumno::whereNull('codigo_qr')
            ->chunkById(500, function ($alumnos) {
                foreach ($alumnos as $alumno) {
                    $alumno->codigo_qr = Str::uuid()->toString();
                    $alumno->save();
                }
            });
    }
}
