<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// sin politicas: la api publica de supabase no puede leer nada, solo el nucleo con su usuario
return new class extends Migration
{
    private $tablas = [
        'users', 'password_reset_tokens', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches',
        'failed_jobs', 'personal_access_tokens', 'migrations', 'nodos', 'medicos', 'pacientes',
        'expedientes', 'medicamentos', 'recetas', 'receta_items', 'consumos', 'recargas',
    ];

    public function up(): void
    {
        foreach ($this->tablas as $t) {
            DB::statement("alter table $t enable row level security");
        }
    }

    public function down(): void
    {
        foreach ($this->tablas as $t) {
            DB::statement("alter table $t disable row level security");
        }
    }
};
