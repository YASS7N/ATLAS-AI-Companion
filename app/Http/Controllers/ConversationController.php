<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Message;

class ConversationController extends Controller
{
    // Get all conversations for current user
    public function index(Request $request)
    {
        $userId = $request->input('user_id') ?? null;
        $conversations = Conversation::where('user_id', $userId)
            ->latest()
            ->get(['id', 'title', 'created_at']);
        return response()->json($conversations);
    }

    // Get messages for a specific conversation
    public function show($id)
    {
        $messages = Message::where('conversation_id', $id)
            ->orderBy('created_at', 'asc')
            ->get(['role', 'content', 'created_at']);
        return response()->json($messages);
    }

    // Delete a conversation
    public function destroy($id)
    {
        $conv = Conversation::findOrFail($id);
        $conv->delete();
        return response()->json(['success' => true]);
    }
}
