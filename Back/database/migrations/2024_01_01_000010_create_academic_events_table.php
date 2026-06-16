<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description')->nullable();
            $table->date('event_date');
            $table->string('time')->nullable();
            $table->string('location')->nullable();
            $table->enum('type', ['academico', 'cultural', 'deportivo', 'administrativo'])->default('academico');
            $table->enum('status', ['planificado', 'confirmado', 'cancelado'])->default('planificado');
            $table->string('color')->default('#6366f1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
};
