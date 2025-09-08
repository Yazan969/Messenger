<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::where('recipient_id', Auth::id())

        ->orWhere('sender_id', Auth::id())
        ->with(['sender', 'recipient'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('conversation_id');

        $unreadCount = Message::where('recipient_id', Auth::id())
        ->where('is_read', false)
        ->count();

        return view('messages.index', compact('messages', 'unreadCount'));
    }

    public function create() 
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('messages.create', compact('users'));
    }

    public function store(Request $request) 
{
    $validated = $request->validate([
        'recipient_id'=> 'required|exists:users,id',
        'subject'=> 'required|string|max:255',
        'body'=> 'required|string'
    ]);

    $conversationId = uniqid(); // selalu buat baru di pesan pertama

    Message::create([
        'sender_id'      => Auth::id(),
        'recipient_id'   => $validated['recipient_id'],
        'subject'        => $validated['subject'],
        'body'           => $validated['body'],
        'conversation_id'=> $conversationId,
        'is_read'        => false,
    ]);

    // dd($validated);

    return redirect()->route('messages.index')
        ->with('success', 'Pesan Berhasil Dikirim!');
}


    public function show (Message $message) 
    {
        if ($message->recipient_id !== Auth::id() && $message->sender_id !== Auth::id()) {
            abort(403);
        }

        if($message->recipient_id === Auth::id() && !$message->is_read) {
            $message->update(['is_read'=>true]);
        }

        $conversation = Message::where('conversation_id', $message->conversation_id)
            ->with(['sender', 'recipient'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        return view('messages.show', compact('conversation', 'message'));
    }

    public function destroy(Message $message)
    {
        if($message->recipient_id !== Auth::id() && $message->sender_id === Auth::id()) {
            abort(403);
        }

        $message->delete();

        return redirect()->route('messages.index')
            ->with('success', 'Pesan Berhasil Dihapus!');
    }

    public function reply(Request $request, Message $originalMessage)
{
    $request->validate([
        'body' => 'required|string',
    ]);

    $recipientId = $originalMessage->sender_id === Auth::id()
        ? $originalMessage->recipient_id
        : $originalMessage->sender_id;

    Message::create([
        'sender_id'      => Auth::id(),
        'recipient_id'   => $recipientId,
        'subject'        => 'Re: ' . $originalMessage->subject,
        'body'           => $request->body,
        'conversation_id'=> $originalMessage->conversation_id,
        'is_read'        => false,
    ]);

    return redirect()->route('messages.show', $originalMessage)
        ->with('success', 'Balasan Berhasil Dikirim!');
}

    public function markAsRead(Message $message)
    {
        if ($message->recipient_id === Auth::id()) {
            $message->update(['is_read'=>true]);
            return response()->json(['success' =>true]);
        }

        return response()->json(['success' => false], 403);
    }

}

