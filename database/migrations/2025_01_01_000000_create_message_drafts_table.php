// database/migrations/2025_01_01_000000_create_message_drafts_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('message_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->string('to_email')->nullable();          // destinatario opcional
            $table->string('folio', 50)->nullable();
            $table->string('solicitante', 120)->nullable();
            $table->string('oficio_number', 50)->nullable();
            $table->string('subject', 180)->nullable();
            $table->text('body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('message_drafts');
    }
};
