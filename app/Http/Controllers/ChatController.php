<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use App\Models\ChatMessage;
use App\Models\Channel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    // Список всех чатов
    public function index()
    {
        $chats = ChatRoom::with(['user', 'channel'])
            ->where('is_active', true)
            ->withCount(['participants', 'messages'])
            ->latest()
            ->paginate(20);
            
        $popularChats = ChatRoom::withCount('participants')
            ->where('is_active', true)
            ->orderBy('participants_count', 'desc')
            ->limit(5)
            ->get();
            
        return view('chats.index', compact('chats', 'popularChats'));
    }

    // Показать конкретный чат
    public function show(ChatRoom $chat)
    {
        // Проверяем доступ
        if ($chat->is_private && !$chat->isParticipant(auth()->id())) {
            abort(403, 'This chat is private.');
        }
        
        // Добавляем пользователя в участники если он еще не добавлен
        if (!$chat->isParticipant(auth()->id())) {
            $chat->addParticipant(auth()->id());
        }
        
        // Обновляем время последнего просмотра
        DB::table('chat_user')
            ->where('chat_room_id', $chat->id)
            ->where('user_id', auth()->id())
            ->update(['last_seen' => now()]);
        
        $messages = $chat->messages()
            ->with('user')
            ->latest()
            ->paginate(50);
            
        $participants = $chat->activeParticipants()
            ->withCount(['chatMessages' => function($q) use ($chat) {
                $q->where('chat_room_id', $chat->id);
            }])
            ->get();
            
        return view('chats.show', compact('chat', 'messages', 'participants'));
    }

    // Создание чата
    public function create()
    {
        $channels = Channel::where('is_active', true)->orderBy('order')->get();
        return view('chats.create', compact('channels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'channel_id' => 'nullable|exists:channels,id',
            'is_private' => 'boolean',
            'max_participants' => 'integer|min:2|max:200',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_private'] = $request->has('is_private');
        
        $chat = ChatRoom::create($validated);
        
        // Добавляем создателя как админа
        $chat->addParticipant(auth()->id(), true);

        return redirect()->route('chats.show', $chat)
            ->with('success', 'Chat room created successfully!');
    }

    // Отправка сообщения
    public function sendMessage(Request $request, ChatRoom $chat)
    {
        // Проверяем доступ
        if (!$chat->isParticipant(auth()->id())) {
            return response()->json(['error' => 'Not authorized'], 403);
        }
        
        // Проверяем не забанен ли пользователь
        $userStatus = DB::table('chat_user')
            ->where('chat_room_id', $chat->id)
            ->where('user_id', auth()->id())
            ->first();
            
        if ($userStatus && ($userStatus->is_banned || $userStatus->is_muted)) {
            return response()->json(['error' => 'You are banned or muted in this chat'], 403);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = ChatMessage::create([
            'chat_room_id' => $chat->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        // Обновляем время последнего сообщения в чате
        $chat->touch();
        
        // Рассылаем событие о новом сообщении (для реального времени)
        // broadcast(new NewChatMessage($message))->toOthers();
        
        return response()->json([
            'success' => true,
            'message' => $message->load('user')
        ]);
    }

    // Управление участниками
    public function manageParticipants(ChatRoom $chat)
    {
        // Только админы могут управлять участниками
        if (!auth()->user()->is_admin && 
            !$chat->participants()->where('user_id', auth()->id())->where('is_admin', true)->exists()) {
            abort(403, 'Not authorized');
        }
        
        $participants = $chat->participants()
            ->withPivot('joined_at', 'last_seen', 'is_admin', 'is_muted', 'is_banned')
            ->get();
            
        return view('chats.manage', compact('chat', 'participants'));
    }

    // Пригласить пользователя в чат
    public function inviteUser(Request $request, ChatRoom $chat)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'is_admin' => 'boolean',
        ]);

        // Проверяем права
        if (!$chat->participants()->where('user_id', auth()->id())->where('is_admin', true)->exists()) {
            abort(403, 'Not authorized');
        }

        $chat->addParticipant($request->user_id, $request->is_admin ?? false);

        return back()->with('success', 'User invited successfully');
    }

    // Покинуть чат
    public function leaveChat(ChatRoom $chat)
    {
        $chat->removeParticipant(auth()->id());
        
        return redirect()->route('chats.index')
            ->with('success', 'You left the chat room');
    }

    // Удалить чат (только админ или создатель)
    public function destroy(ChatRoom $chat)
    {
        if (auth()->id() !== $chat->user_id && !auth()->user()->is_admin) {
            abort(403, 'Not authorized');
        }

        $chat->update(['is_active' => false]);
        $chat->delete();

        return redirect()->route('chats.index')
            ->with('success', 'Chat room deleted successfully');
    }
}
