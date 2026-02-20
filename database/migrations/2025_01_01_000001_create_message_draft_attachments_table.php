// database/migrations/2025_01_01_000001_create_message_draft_attachments_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('message_draft_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_draft_id')->constrained('message_drafts')->cascadeOnDelete();
            $table->string('original_name');
            $table->string('stored_path'); // p. ej. drafts/{id}/uuid.ext
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('message_draft_attachments');
    }
};
