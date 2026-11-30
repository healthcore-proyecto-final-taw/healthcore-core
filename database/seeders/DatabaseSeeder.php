<?php

namespace Database\Seeders;

use App\Models\Medicamento;
use App\Models\Medico;
use App\Models\Nodo;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@healthcore.test')],
            ['name' => 'Administrador', 'password' => env('ADMIN_PASSWORD', 'admin123')]
        );

        Medico::updateOrCreate(['email' => 'laura.mendoza@healthcore.test'], [
            'nombre' => 'Dra. Laura Mendoza', 'cedula' => '12345678', 'password' => 'medico123',
        ]);
        Medico::updateOrCreate(['email' => 'carlos.ruiz@healthcore.test'], [
            'nombre' => 'Dr. Carlos Ruiz', 'cedula' => '87654321', 'password' => 'medico123',
        ]);

        $pacientes = [
            ['Juan Perez Lopez', 'PELJ900101HGTRPN01', '1990-01-01', 1500],
            ['Maria Gonzalez Ramirez', 'GORM850512MGTNMR02', '1985-05-12', 800],
            ['Pedro Hernandez Soto', 'HESP000720HGTRTD03', '2000-07-20', 100],
        ];
        foreach ($pacientes as $p) {
            Paciente::updateOrCreate(['curp' => $p[1]], [
                'nombre' => $p[0], 'fecha_nacimiento' => $p[2], 'cobertura' => $p[3],
            ]);
        }

        $medicamentos = [
            ['MED-001', 'Paracetamol 500 mg', false, 35],
            ['MED-002', 'Ibuprofeno 400 mg', false, 45],
            ['MED-003', 'Amoxicilina 500 mg', false, 120],
            ['MED-004', 'Omeprazol 20 mg', false, 60],
            ['MED-005', 'Tramadol 50 mg', true, 180],
            ['MED-006', 'Clonazepam 2 mg', true, 150],
        ];
        foreach ($medicamentos as $m) {
            Medicamento::updateOrCreate(['clave' => $m[0]], [
                'nombre' => $m[1], 'controlado' => $m[2], 'precio' => $m[3],
            ]);
        }

        // api keys de prueba, solo la primera vez
        if (Nodo::count() == 0) {
            foreach (['clinico' => 'Centro clinico de prueba', 'dispensador' => 'Dispensador de prueba'] as $tipo => $nombre) {
                $key = 'hc_' . Str::random(40);
                Nodo::create(['nombre' => $nombre, 'tipo' => $tipo, 'api_key_hash' => hash('sha256', $key)]);
                $this->command->info("$tipo: $key");
            }
        }
    }
}
