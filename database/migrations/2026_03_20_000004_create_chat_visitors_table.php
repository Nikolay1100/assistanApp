<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
      public function up(): void
      {
            if (!Schema::hasTable('chat_visitors')) {
                  Schema::create('chat_visitors', function (Blueprint $table) {
                        $table->id();
                        $table->string('external_user_id')->unique();
                        $table->string('domain')->nullable();
                        $table->json('metadata')->nullable();
                        $table->timestamps();
                  });
            }
      }

      public function down(): void
      {
            Schema::dropIfExists('chat_visitors');
      }
};
