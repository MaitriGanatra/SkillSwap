<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\SkillRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * List all conversations for the authenticated user.
     * Groups multiple skill-swap conversations with the same person into one thread.
     */
    public function index()
    {
        $user = Auth::user();

        // Auto-create conversations for all accepted swaps where one doesn't exist yet
        $acceptedSwaps = SkillRequest::where('status', 'accepted')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                  ->orWhere('receiver_id', $user->id);
            })
            ->get();

        foreach ($acceptedSwaps as $swap) {
            Conversation::firstOrCreate(
                ['skill_request_id' => $swap->id],
                [
                    'user_one_id' => $swap->sender_id,
                    'user_two_id' => $swap->receiver_id,
                ]
            );
        }

        // Load all conversations this user is part of
        $allConversations = Conversation::with(['userOne', 'userTwo', 'latestMessage', 'skillRequest.skill'])
            ->where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->get()
            ->sortByDesc(fn($c) => optional($c->latestMessage)->created_at);

        // De-duplicate: keep only ONE conversation entry per partner.
        // If multiple skill-swaps exist with the same person, show the most recent one.
        $conversations = $allConversations->unique(function ($conv) use ($user) {
            return $conv->otherUser($user->id)->id;
        })->values();

        // Pre-compute unread counts (sum across ALL convs with that partner)
        $conversations->each(function ($conv) use ($user, $allConversations) {
            $partnerId = $conv->otherUser($user->id)->id;
            $conv->unread = $allConversations->filter(function ($c) use ($user, $partnerId) {
                return $c->otherUser($user->id)->id === $partnerId;
            })->sum(fn($c) => $c->unreadCountFor($user->id));
        });

        $totalUnread = $conversations->sum('unread');

        return view('user.messages', compact('conversations', 'totalUnread'));
    }

    /**
     * Show a single conversation thread.
     */
    public function show(int $id)
    {
        $user = Auth::user();

        $conversation = Conversation::with(['userOne', 'userTwo', 'messages.sender', 'skillRequest.skill'])
            ->where(function ($q) use ($user) {
                $q->where('user_one_id', $user->id)
                  ->orWhere('user_two_id', $user->id);
            })
            ->findOrFail($id);

        // Mark all messages from the other person as read
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // For the sidebar unread badge — de-duplicated by partner
        $allRaw = Conversation::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->get();

        $allConversations = $allRaw->unique(function ($c) use ($user) {
            return $c->otherUser($user->id)->id;
        })->values();

        $totalUnread = $allRaw->sum(fn($c) => $c->unreadCountFor($user->id));

        return view('user.messages', compact('conversation', 'totalUnread', 'allConversations'));
    }

    /**
     * Send a message.
     */
    public function send(Request $request, int $id)
    {
        $request->validate(['body' => 'required|string|max:2000']);

        $user = Auth::user();

        $conversation = Conversation::where(function ($q) use ($user) {
            $q->where('user_one_id', $user->id)
              ->orWhere('user_two_id', $user->id);
        })->findOrFail($id);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $user->id,
            'body'            => $request->body,
            'is_read'         => false,
        ]);

        return redirect()->route('user.messages.show', $id);
    }
}
