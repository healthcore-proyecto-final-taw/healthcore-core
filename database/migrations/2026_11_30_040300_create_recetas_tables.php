<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recetas', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique();
            $table->foreignId('paciente_id')->constrained('pacientes');
            $table->foreignId('medico_id')->constrained('medicos');
            $table->foreignId('expediente_id')->nullable()->constrained('expedientes');
            $table->string('estado')->default('vigente'); // vigente, surtida o vencida
            $table->string('firma', 64);
            $table->timestamp('vence_en');
            $table->timestamp('surtida_en')->nullable();
            $table->foreignId('nodo_surtido_id')->nullable()->constrained('nodos');
            $table->timestamps();
        });

        Schema::create('receta_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained('recetas')->cascadeOnDelete();
            $table->foreignId('medicamento_id')->constrained('medicamentos');
            $table->integer('cantidad');
        });

        Schema::create('consumos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained('recetas');
            $table->foreignId('medicamento_id')->constrained('medicamentos');
            $table->integer('cantidad');
            $table->foreignId('nodo_id')->constrained('nodos');
            $table->string('idempotency_key')->index();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('recargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes');
            $table->decimal('monto', 10, 2);
            $table->foreignId('nodo_id')->constrained('nodos');
            $table->string('idempotency_key')->unique();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recargas');
        Schema::dropIfExists('consumos');
        Schema::dropIfExists('receta_items');
        Schema::dropIfExists('recetas');
    }
};
