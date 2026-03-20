<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
      public function up(): void
      {
            if (!Schema::hasTable('chat_messages')) {
                  Schema::create('chat_messages', function (Blueprint $table) {
                        $table->id();
                        $table->foreignId('chat_visitor_id')->constrained('chat_visitors')->onDelete('cascade');
                        $table->string('role'); // user, assistant
                        $table->text('content');
                        $table->timestamps();

                        // Optimized index for history retrieval
                        $table->index(['chat_visitor_id', 'created_at']);
                  });
            }
      }

      public function down(): void
      {
            Schema::dropIfExists('chat_messages');
      }
};
