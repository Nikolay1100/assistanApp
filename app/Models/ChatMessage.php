<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatMessage extends Model
{
      protected $fillable = ['chat_visitor_id', 'role', 'content'];

      public function visitor(): BelongsTo
      {
            return $this->belongsTo(ChatVisitor::class , 'chat_visitor_id');
      }
}
