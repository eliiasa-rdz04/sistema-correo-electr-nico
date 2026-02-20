<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('messages', function (Blueprint $table) {
            $table->string('folio', 50)->nullable()->after('recipient_id');
            $table->string('solicitante', 120)->nullable()->after('folio');
            $table->string('oficio_number', 50)->nullable()->after('solicitante');

            // Índices útiles (opcionales)
            $table->index('folio');
            $table->index('solicitante');
            $table->index('oficio_number');
            // Si QUIERES folio único: $table->unique('folio'); (MySQL permite múltiples NULL en UNIQUE)
        });
    }

    public function down(): void {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['folio']);
            $table->dropIndex(['solicitante']);
            $table->dropIndex(['oficio_number']);
            // $table->dropUnique(['messages_folio_unique']); // si añadiste unique
            $table->dropColumn(['folio','solicitante','oficio_number']);
        });
    }
};
