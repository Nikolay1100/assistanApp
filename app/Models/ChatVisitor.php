<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatVisitor extends Model
{
      protected $fillable = ['external_user_id', 'domain', 'metadata'];

      protected $casts = [
            'metadata' => 'array',
      ];

      public function messages(): HasMany
      {
            return $this->hasMany(ChatMessage::class);
      }
}
