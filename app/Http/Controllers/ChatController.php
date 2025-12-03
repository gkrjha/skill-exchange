<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $conversations = $user->conversations()
            ->with(['participants', 'messages' => function ($query) {
                $query->latest()->limit(1);
            }])
            ->get()
            ->sortByDesc(function ($conversation) {
                return $conversation->messages->first()->created_at ?? $conversation->created_at;
            });

        return view('chat.index', compact('conversations'));
    }

    public function show($id)
    {
        $conversation = Conversation::with(['participants', 'messages.user'])
            ->findOrFail($id);

        $user = Auth::user();

        if (!$conversation->participants->contains($user)) {
            abort(403);
        }

        // Mark messages as read
        $conversation->messages()
            ->where('user_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $otherParticipant = $conversation->participants->where('id', '!=', $user->id)->first();

        return view('chat.show', compact('conversation', 'otherParticipant'));
    }

    public function storeMessage(Request $request, $conversationId)
    {
        $request->validate([
            'body' => 'required|string|max:2000'
        ]);

        $conversation = Conversation::findOrFail($conversationId);

        if (!$conversation->participants->contains(Auth::id())) {
            abort(403);
        }

        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'body' => $request->body
        ]);

        // Broadcast message
        event(new \App\Events\MessageSent($message));

        return response()->json(['success' => true]);
    }

    public function startConversation(Request $request, $userId)
    {
        $otherUser = User::findOrFail($userId);
        $currentUser = Auth::user();

        // Check if conversation already exists
        $existingConversation = $currentUser->conversations()
            ->whereHas('participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->first();

        if ($existingConversation) {
            return redirect('/chat/' . $existingConversation->id);
        }

        // Create new conversation
        $conversation = Conversation::create([
            'title' => 'Chat between ' . $currentUser->name . ' and ' . $otherUser->name
        ]);

        $conversation->addParticipant($currentUser->id);
        $conversation->addParticipant($otherUser->id);

        return redirect('/chat/' . $conversation->id);
    }

    public function getMessages($conversationId)
    {
        $conversation = Conversation::with(['messages.user'])->findOrFail($conversationId);

        if (!$conversation->participants->contains(Auth::id())) {
            abort(403);
        }

        return response()->json([
            'messages' => $conversation->messages->load('user'),
            'participants' => $conversation->participants
        ]);
    }
}
