<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event', 50);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->unsignedBigInteger('actor_id')->nullable(); // sengaja tanpa FK: log harus bertahan walau user/post dihapus
            $table->json('payload')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('event');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
