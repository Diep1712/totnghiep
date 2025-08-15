<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // <-- Thêm DB facade để dùng các hàm raw
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Phương thức này dùng để hiển thị giao diện chat ban đầu cho cả Admin và Client.
     * Nó tải tất cả dữ liệu cần thiết cho lần đầu tiên mở trang.
     */
    public function index($receiverId = null)
    {
        $user = auth()->user();
        $currentUserId = $user->id;

        // Nếu là client, họ chỉ có thể chat với admin (user_id = 1)
        if ($user->role !== 'admin' && $receiverId === null) {
            $receiverId = 1; // Mặc định chat với admin
        }

        // --- Xử lý lấy thông tin người nhận và tin nhắn cho khung chat chính ---
        $receiver = null;
        $messages = [];

        if ($receiverId) {
            $receiver = User::find($receiverId);

            if($receiver) {
                // Đánh dấu tin nhắn là đã đọc khi mở cuộc trò chuyện
                Message::where('sender_id', $receiverId)
                    ->where('receiver_id', $currentUserId)
                    ->where('is_read', false)
                    ->update(['is_read' => true]);

                // Lấy tất cả tin nhắn giữa 2 người
                $messages = Message::where(function ($query) use ($currentUserId, $receiverId) {
                        $query->where('sender_id', $currentUserId)->where('receiver_id', $receiverId);
                    })->orWhere(function ($query) use ($currentUserId, $receiverId) {
                        $query->where('sender_id', $receiverId)->where('receiver_id', $currentUserId);
                    })
                    ->with('sender')
                    ->orderBy('created_at')->get();
            }
        }
        
        // --- Lấy danh sách người dùng để hiển thị bên sidebar (chỉ dành cho admin) ---
        $users = collect(); // Khởi tạo một collection rỗng
        if ($user->role === 'admin') {
            
            // ======================================================================
            // === TỐI ƯU HÓA: Thay thế vòng lặp gây ra N+1 query problem ở đây ===
            // ======================================================================

            // 1. Lấy ID của tất cả người dùng mà admin đã trò chuyện
            $sentTo = Message::where('sender_id', $currentUserId)->pluck('receiver_id');
            $receivedFrom = Message::where('receiver_id', $currentUserId)->pluck('sender_id');
            $chattedUserIds = $sentTo->merge($receivedFrom)->unique();
            
            if ($chattedUserIds->isNotEmpty()) {
                // 2. Lấy tất cả user liên quan trong 1 query
                $users = User::whereIn('id', $chattedUserIds)->get()->keyBy('id');

                // 3. Lấy số tin nhắn chưa đọc từ mỗi user trong 1 query
                $unreadCounts = Message::select('sender_id', DB::raw('count(*) as count'))
                    ->where('receiver_id', $currentUserId)
                    ->where('is_read', false)
                    ->groupBy('sender_id')
                    ->get()
                    ->pluck('count', 'sender_id');

                // 4. Lấy tin nhắn cuối cùng của mỗi cuộc trò chuyện trong 1 query
                $subQuery = Message::selectRaw('MAX(id)')
                    ->where(function($q) use ($currentUserId) {
                        $q->where('sender_id', $currentUserId)->orWhere('receiver_id', $currentUserId);
                    })
                    ->groupBy(DB::raw("IF(sender_id = {$currentUserId}, receiver_id, sender_id)"));
                    
                $latestMessages = Message::whereIn('id', $subQuery)
                    ->get()
                    ->keyBy(function ($message) use ($currentUserId) {
                        return $message->sender_id == $currentUserId ? $message->receiver_id : $message->sender_id;
                    });
                
                // 5. Gán tin nhắn cuối cùng và số tin chưa đọc vào danh sách user
                //    (Không có query nào được thực thi trong vòng lặp này)
                foreach ($users as $u) {
                    $u->last_message = $latestMessages->get($u->id);
                    $u->unread_count = $unreadCounts->get($u->id, 0); // Mặc định là 0 nếu không có
                }

                // 6. Sắp xếp danh sách user dựa trên thời gian của tin nhắn cuối cùng
                $users = $users->sortByDesc(fn($u) => optional($u->last_message)->created_at);
            }
        }

        // Quyết định sẽ trả về view nào dựa trên vai trò
        $viewName = $user->role === 'admin' ? 'messages.chat' : 'messages.messages';
        
        // Trả về view tương ứng với vai trò của người dùng
        return view($viewName, compact('receiver', 'messages', 'users'));
    }

    /*
    |--------------------------------------------------------------------------
    | API Methods - Các hàm dùng cho JavaScript (Giữ nguyên)
    |--------------------------------------------------------------------------
    */

    /**
     * API để gửi tin nhắn (văn bản hoặc hình ảnh)
     */
    public function sendMessageApi(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'nullable|string|max:5000', 
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', 
        ]);

        if (!$request->filled('content') && !$request->hasFile('image')) {
            return response()->json(['status' => 'error', 'message' => 'Nội dung hoặc hình ảnh là bắt buộc.'], 422);
        }

        $messageContent = '';
        $messageType = 'text';

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('messages', 'public');
            $messageContent = $path;
            $messageType = 'image';
        } else {
            $messageContent = $request->content;
        }

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'content'     => $messageContent,
            'type'        => $messageType,
            'is_read'     => false
        ]);
        
        $message->load('sender'); 

        return response()->json(['status' => 'success', 'message' => $message]);
    }

    /**
     * API để lấy tin nhắn mới
     */
    public function getMessagesApi(Request $request, $receiverId)
    {
        $user = auth()->user();
        $lastMessageId = $request->query('last_message_id', 0);
    
        $messages = Message::where(function ($query) use ($user, $receiverId) {
                $query->where('sender_id', $user->id)->where('receiver_id', $receiverId);
            })->orWhere(function ($query) use ($user, $receiverId) {
                $query->where('sender_id', $receiverId)->where('receiver_id', $user->id);
            })
            ->where('id', '>', $lastMessageId)
            ->with('sender')
            ->orderBy('created_at')
            ->get();
    
        if ($messages->isNotEmpty()) {
            Message::where('sender_id', $receiverId)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }
        
        return response()->json($messages);
    }
}