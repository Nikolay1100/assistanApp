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

            // Get history for context (last 20 messages to prevent token overflow)
            $history = $visitor->messages()
                  ->orderBy('created_at', 'desc')
                  ->take(20)
                  ->get()
                  ->reverse()
                  ->values()
                  ->map(fn($msg) => [
            'role' => $msg->role,
            'content' => $msg->content,
            ])
                  ->toArray();

            // Get AI response
            $systemPrompt = [
                  'role' => 'system',
                  'content' => config('services.openrouter.prompt'),
            ];
            array_unshift($history, $systemPrompt);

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

            // Fetch only the last 50 messages to keep loading fast
            $messages = $visitor->messages()
                  ->orderBy('created_at', 'desc')
                  ->take(50)
                  ->get()
                  ->reverse()
                  ->values();

            return response()->json($messages);
      }
}
