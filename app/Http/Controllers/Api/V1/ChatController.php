<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatVisitor;
use App\Services\OpenRouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
      protected OpenRouterService $aiService;

      public function __construct(OpenRouterService $aiService)
      {
            $this->aiService = $aiService;
      }

      public function chat(Request $request)
      {
            $request->validate([
                  'user_id' => 'required|string',
                  'message' => 'required|string',
                  'domain' => 'nullable|string',
            ]);

            // Find or create visitor
            $visitor = ChatVisitor::firstOrCreate(
            ['external_user_id' => $request->user_id],
            ['domain' => $request->domain]
            );

            // Save user message
            $visitor->messages()->create([
                  'role' => 'user',
                  'content' => $request->message,
            ]);

            // Get history for context
            $history = $visitor->messages()
                  ->orderBy('created_at', 'asc')
                  ->get()
                  ->map(fn($msg) => [
            'role' => $msg->role,
            'content' => $msg->content,
            ])
                  ->toArray();

            // Get AI response
            $aiResponse = $this->aiService->getChatResponse($history);

            // Save AI response
            $visitor->messages()->create([
                  'role' => 'assistant',
                  'content' => $aiResponse,
            ]);

            return response()->json([
                  'status' => 'success',
                  'message' => $aiResponse,
            ]);
      }

      public function history(Request $request)
      {
            $request->validate([
                  'user_id' => 'required|string',
            ]);

            $visitor = ChatVisitor::where('external_user_id', $request->user_id)->first();

            if (!$visitor) {
                  return response()->json([]);
            }

            $messages = $visitor->messages()
                  ->orderBy('created_at', 'asc')
                  ->get();

            return response()->json($messages);
      }
}
