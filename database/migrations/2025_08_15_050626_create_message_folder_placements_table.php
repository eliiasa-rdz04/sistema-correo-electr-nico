<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('message_folder_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('folder_id')->constrained('folders')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['message_id','user_id']); // 1 carpeta por usuario para ese mensaje
            $table->index(['user_id','folder_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('message_folder_placements');
    }
};
