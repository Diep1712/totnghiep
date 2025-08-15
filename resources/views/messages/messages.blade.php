<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hỗ trợ trực tuyến</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        /* === BIẾN MÀU & THIẾT LẬP CƠ BẢN === */
        :root {
            --primary-color: #6366F1;
            --primary-gradient: linear-gradient(145deg, #6366F1 0%, #4F46E5 100%);
            --primary-color-light: #EEF2FF; /* Màu nền cho item active */
            --sent-text-color: #ffffff;
            --received-bg: #F3F4F6;
            --widget-bg: #ffffff;
            --sidebar-bg: #F9FAFB;
            --text-color: #1F2937;
            --text-secondary: #6B7281;
            --border-color: #E5E7EB;
            --online-indicator: #10B981;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            background-color: #E5E7EB;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        /* === BỐ CỤC CHÍNH 2 CỘT === */
        .chat-app-container {
            width: 100%;
            max-width: 1100px;
            height: 90vh;
            max-height: 800px;
            background-color: var(--widget-bg);
            border-radius: 24px;
            box-shadow: 0 20px 50px -10px rgba(31, 41, 55, 0.2);
            display: flex;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        /* --- CỘT 1: DANH SÁCH CUỘC TRÒ CHUYỆN (SIDEBAR) --- */
        .conversation-sidebar {
            width: 320px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid var(--border-color);
            flex-shrink: 0;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            color: var(--text-color);
        }
        /* (Bạn có thể thêm thanh tìm kiếm ở đây sau) */

        .conversation-list {
            flex-grow: 1;
            overflow-y: auto;
            padding: 8px;
        }
        
        .conversation-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            text-decoration: none;
            color: inherit;
        }
        
        .conversation-item:hover {
            background-color: var(--received-bg);
        }

        .conversation-item.active {
            background-color: var(--primary-color-light);
        }

        .conversation-item .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .convo-details {
            flex-grow: 1;
            overflow: hidden;
        }

        .convo-details .name {
            font-weight: 600;
            color: var(--text-color);
        }
        
        .convo-details .last-message {
            font-size: 0.9rem;
            color: var(--text-secondary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* === CỘT 2: KHUNG CHAT CHÍNH === */
        .chat-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        /* --- HEADER --- */
        .chat-header {
            padding: 24px;
            background: var(--widget-bg);
            border-bottom: 1px solid var(--border-color);
            color: var(--text-color);
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            z-index: 10;
        }

        /* Nút quay lại trên mobile */
        #back-to-list-btn {
            display: none; /* Mặc định ẩn trên desktop */
        }
        
        .chat-header .avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--widget-bg);
            box-shadow: 0 0 0 2px var(--primary-color);
        }
        
        .chat-header .info .name { font-weight: 600; font-size: 1.1rem; }
        .chat-header .info .status {
            font-size: 0.85rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .online-indicator {
            width: 8px;
            height: 8px;
            background-color: var(--online-indicator);
            border-radius: 50%;
        }

        /* --- DANH SÁCH TIN NHẮN --- */
        .message-list {
            flex-grow: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message {
            display: flex;
            max-width: 80%;
            animation: fadeIn 0.3s ease-out;
            margin-bottom: 2px;
            position: relative;
        }

        .message-bubble {
            padding: 12px 16px;
            border-radius: 22px;
            line-height: 1.5;
            font-size: 0.95rem;
            word-wrap: break-word;
            display: inline-block;
        }

        .message-time {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 4px;
            padding: 0 8px;
        }
        
        .message.received { align-self: flex-start; }
        .message.received .message-bubble { background-color: var(--received-bg); color: var(--text-color); }
        .message.received .message-time { text-align: left; }

        .message.sent { align-self: flex-end; }
        .message.sent .message-bubble { background: var(--primary-gradient); color: var(--sent-text-color); }
        .message.sent .message-time { text-align: right; }

        /* Logic nhóm tin nhắn */
        .message.is-group-start.received .message-bubble { border-bottom-left-radius: 6px; }
        .message.is-group-middle.received .message-bubble { border-radius: 6px 22px 22px 6px; }
        .message.is-group-end.received .message-bubble { border-top-left-radius: 6px; }
        .message.is-group-start.sent .message-bubble { border-bottom-right-radius: 6px; }
        .message.is-group-middle.sent .message-bubble { border-radius: 22px 6px 6px 22px; }
        .message.is-group-end.sent .message-bubble { border-top-right-radius: 6px; }
        .message + .message { margin-top: 2px; }
        .message.is-group-middle, .message.is-group-end { margin-top: 0; }
        .message.is-group-middle .message-time, .message.is-group-start .message-time { display: none; }

        /* Tin nhắn hình ảnh */
        .message-bubble.image-bubble { padding: 5px; }
        .message.sent .message-bubble.image-bubble { background: none; }
        .message-bubble img.chat-image {
            max-width: 200px;
            border-radius: 18px;
            display: block;
            cursor: pointer;
        }
        
        /* --- KHUNG NHẬP LIỆU --- */
        .message-input-area {
            padding: 12px 20px;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
            background-color: var(--sidebar-bg); /* Cùng màu với sidebar */
            flex-shrink: 0;
        }

        .input-wrapper {
            flex-grow: 1;
            display: flex;
            align-items: center;
            background-color: var(--widget-bg);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding-left: 10px;
        }
        .input-wrapper:focus-within {
             border-color: var(--primary-color);
             box-shadow: 0 0 0 2px var(--primary-color-light);
        }

        .icon-btn {
            background: none; border: none; cursor: pointer;
            color: var(--text-secondary); padding: 8px; border-radius: 50%;
            display: flex; align-items: center;
            transition: color 0.2s, background-color 0.2s;
        }
        .icon-btn:hover { color: var(--primary-color); background-color: #e5e7eb; }

        .message-input {
            flex-grow: 1; border: none; background: transparent; padding: 12px;
            outline: none; resize: none; max-height: 100px;
            font-size: 1rem; color: var(--text-color);
        }

        #send-btn {
            background: var(--primary-gradient); color: var(--sent-text-color); border: none;
            width: 44px; height: 44px; border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            cursor: pointer; flex-shrink: 0;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        #send-btn:hover { transform: scale(1.05); box-shadow: 0 4px 15px -5px var(--primary-color); }
        #send-btn:active { transform: scale(0.98); }

        /* === RESPONSIVE cho thiết bị di động === */
        @media (max-width: 768px) {
            body { padding: 0; }
            .chat-app-container {
                width: 100%;
                height: 100vh;
                max-height: 100vh;
                border-radius: 0;
                border: none;
            }

            .conversation-sidebar {
                width: 100%;
                position: absolute;
                left: 0;
                top: 0;
                height: 100%;
                transition: transform 0.3s ease-in-out;
                transform: translateX(0);
                z-index: 100;
            }

            .chat-area {
                width: 100%;
                position: absolute;
                left: 0;
                top: 0;
                height: 100%;
                transition: transform 0.3s ease-in-out;
                transform: translateX(100%);
                z-index: 100;
            }

            /* Khi một cuộc trò chuyện được mở trên mobile */
            .chat-app-container.chat-active .conversation-sidebar {
                transform: translateX(-100%);
            }
            .chat-app-container.chat-active .chat-area {
                transform: translateX(0);
            }

            #back-to-list-btn {
                display: flex; /* Hiện nút quay lại */
            }
        }
    </style>
</head>
<body>

<div class="chat-app-container">
    <aside class="conversation-sidebar">
        <header class="sidebar-header">
            <h2>Trò chuyện</h2>
        </header>
        <div class="conversation-list">
            @php
                // Giả lập danh sách người dùng để hiển thị
                $conversations = [
                    (object)['id' => 1, 'name' => 'Hỗ trợ khách hàng', 'latest_message' => 'Xin chào! Chúng tôi có thể giúp gì cho bạn?'],
                    (object)['id' => 2, 'name' => 'Nguyễn Văn A', 'latest_message' => 'Cảm ơn bạn nhiều nhé!'],
                    (object)['id' => 3, 'name' => 'Trần Thị B', 'latest_message' => 'Ok, tôi đã hiểu.'],
                ];
                $currentReceiverId = $receiver->id ?? 1;
            @endphp
            
            @foreach($conversations as $convo)
                <a href="{{ route('user.home', ['receiverId' => $convo->id]) }}" class="conversation-item {{ $currentReceiverId == $convo->id ? 'active' : '' }}" data-user-id="{{ $convo->id }}">
                    <img src="https://i.pravatar.cc/48?u={{ $convo->id }}" alt="Avatar" class="avatar">
                    <div class="convo-details">
                        <div class="name">{{ $convo->name }}</div>
                        <p class="last-message">{{ $convo->latest_message }}</p>
                    </div>
                </a>
            @endforeach
            
        </div>
    </aside>

    <main class="chat-area">
        @if($receiver)
            <header class="chat-header">
                <button class="icon-btn" id="back-to-list-btn"><i data-feather="arrow-left"></i></button>
                <img src="{{ asset('storage/users/' . $receiver->id . '.jpg') }}" 
                     onerror="this.onerror=null; this.src='https://i.pravatar.cc/52?u={{ $receiver->id }}';" 
                     alt="Avatar" class="avatar">
                <div class="info">
                    <h3 class="name">{{ $receiver->name }}</h3>
                    <div class="status"><div class="online-indicator"></div>Đang hoạt động</div>
                </div>
            </header>

            <div class="message-list" id="message-list">
                @foreach($messages as $message)
                    <div class="message {{ $message->sender_id == auth()->id() ? 'sent' : 'received' }}" data-message-id="{{ $message->id }}" data-sender-id="{{ $message->sender_id }}">
                        <div class="message-content">
                            @if($message->type === 'image')
                                <div class="message-bubble image-bubble">
                                    <a href="{{ asset('storage/' . $message->content) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $message->content) }}" class="chat-image" alt="Hình ảnh">
                                    </a>
                                </div>
                            @else
                                <div class="message-bubble">{!! nl2br(e($message->content)) !!}</div>
                            @endif
                        </div>
                        <div class="message-time">{{ $message->created_at->format('H:i') }}</div>
                    </div>
                @endforeach
            </div>

            <footer class="message-input-area">
                <input type="file" id="image-input" hidden accept="image/*">
                <div class="input-wrapper">
                    <button class="icon-btn" id="attach-btn" title="Đính kèm ảnh"><i data-feather="paperclip"></i></button>
                    <textarea id="message-input" class="message-input" placeholder="Nhập tin nhắn..." rows="1"></textarea>
                </div>
                <button id="send-btn" title="Gửi"><i data-feather="send"></i></button>
            </footer>
        @else
            <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%; color: var(--text-secondary); text-align: center; padding: 20px;">
                <i data-feather="message-square" style="width: 60px; height: 60px; margin-bottom: 20px;"></i>
                <h2>Vui lòng chọn một cuộc trò chuyện</h2>
                <p>Bắt đầu cuộc hội thoại từ danh sách bên trái.</p>
            </div>
        @endif
    </main>
</div>

<script>
    feather.replace();
    
    document.addEventListener('DOMContentLoaded', () => {
        const chatContainer = document.querySelector('.chat-app-container');
        const conversationItems = document.querySelectorAll('.conversation-item');
        const backToListBtn = document.getElementById('back-to-list-btn');

        // Logic xử lý giao diện mobile
        if (window.innerWidth <= 768) {
             // Mặc định, nếu có cuộc trò chuyện được chọn, hiển thị màn hình chat
            @if($receiver)
                chatContainer.classList.add('chat-active');
            @endif
        }
        
        conversationItems.forEach(item => {
            item.addEventListener('click', (e) => {
                // Ngăn chuyển trang mặc định để xử lý giao diện mobile
                if (window.innerWidth <= 768) {
                    e.preventDefault(); 
                    chatContainer.classList.add('chat-active');
                    // Trong ứng dụng thực tế (SPA), bạn sẽ fetch dữ liệu tại đây
                    // thay vì để link `<a>` tải lại trang.
                    // Tạm thời, chúng ta vẫn điều hướng sau khi hiệu ứng chạy
                    setTimeout(() => window.location.href = item.href, 300);
                }
            });
        });

        if(backToListBtn) {
            backToListBtn.addEventListener('click', () => {
                chatContainer.classList.remove('chat-active');
            });
        }
        
        // --- LOGIC GỬI VÀ NHẬN TIN NHẮN (GIỮ NGUYÊN) ---
        // Chỉ thực thi nếu có khung chat
        @if($receiver)
            const CURRENT_USER_ID = {{ auth()->id() }};
            const RECEIVER_ID = {{ $receiver->id }};
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const SEND_API_URL = "{{ route('chat.send.api') }}";
            const GET_MESSAGES_BASE_URL = "{{ route('chat.messages.api', ['receiverId' => $receiver->id]) }}";
            const BASE_URL = "{{ url('/') }}";

            const messageList = document.getElementById('message-list');
            const messageInput = document.getElementById('message-input');
            const sendBtn = document.getElementById('send-btn');
            const imageInput = document.getElementById('image-input');
            const attachBtn = document.getElementById('attach-btn');

            function updateMessageGroups() {
                if (!messageList) return;
                const messages = messageList.querySelectorAll('.message');
                messages.forEach((msg, index) => {
                    msg.classList.remove('is-group-start', 'is-group-middle', 'is-group-end', 'is-single');
                    const prevMsg = messages[index - 1];
                    const nextMsg = messages[index + 1];
                    const currentSender = msg.dataset.senderId;
                    const prevSender = prevMsg ? prevMsg.dataset.senderId : null;
                    const nextSender = nextMsg ? nextMsg.dataset.senderId : null;

                    if (currentSender === prevSender && currentSender === nextSender) {
                        msg.classList.add('is-group-middle');
                    } else if (currentSender === prevSender) {
                        msg.classList.add('is-group-end');
                    } else if (currentSender === nextSender) {
                        msg.classList.add('is-group-start');
                    } else {
                        msg.classList.add('is-single');
                    }
                });
            }
            
            function scrollToBottom() { if (messageList) messageList.scrollTop = messageList.scrollHeight; }

            function createMessageElement(msg) {
                const msgContainer = document.createElement('div');
                msgContainer.dataset.messageId = msg.id;
                msgContainer.dataset.senderId = msg.sender_id;
                msgContainer.className = `message ${msg.sender_id == CURRENT_USER_ID ? 'sent' : 'received'}`;
                
                let bubbleContent;
                if (msg.type === 'image') {
                    bubbleContent = `<div class="message-bubble image-bubble"><a href="${BASE_URL}/storage/${msg.content}" target="_blank"><img src="${BASE_URL}/storage/${msg.content}" class="chat-image" alt="Hình ảnh"></a></div>`;
                } else {
                    const content = msg.content.replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\n/g, '<br>');
                    bubbleContent = `<div class="message-bubble">${content}</div>`;
                }
                const time = new Date(msg.created_at).toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
                
                msgContainer.innerHTML = `<div class="message-content">${bubbleContent}</div><div class="message-time">${time}</div>`;
                return msgContainer;
            }

            function appendMessage(msg) { 
                if(messageList && !document.querySelector(`.message[data-message-id='${msg.id}']`)) {
                    messageList.appendChild(createMessageElement(msg)); 
                    updateMessageGroups();
                }
            }
            
            async function handleSendMessage(formData) {
                messageInput.value = '';
                messageInput.style.height = 'auto';
                messageInput.focus();
                try {
                    const response = await fetch(SEND_API_URL, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                        body: formData
                    });
                    const data = await response.json();
                    if (data.status === 'success' && data.message) {
                        appendMessage(data.message);
                        scrollToBottom();
                    } else {
                        alert('Lỗi: ' + (data.message || 'Không rõ nguyên nhân'));
                    }
                } catch (error) {
                    console.error('Send message error:', error);
                    alert('Không thể gửi tin nhắn. Vui lòng thử lại.');
                }
            }
            
            function sendText() {
                const content = messageInput.value.trim();
                if (content === '') return;
                const formData = new FormData();
                formData.append('receiver_id', RECEIVER_ID);
                formData.append('content', content);
                handleSendMessage(formData);
            }

            async function fetchNewMessages() {
                if(!messageList) return;
                const lastMessage = messageList.querySelector('.message:last-child');
                const lastMessageId = lastMessage ? lastMessage.dataset.messageId : 0;
                try {
                    const response = await fetch(`${GET_MESSAGES_BASE_URL}?last_message_id=${lastMessageId}`);
                    const newMessages = await response.json();
                    if (newMessages.length > 0) {
                        const isScrolledToBottom = messageList.scrollHeight - messageList.clientHeight <= messageList.scrollTop + 50;
                        newMessages.forEach(msg => appendMessage(msg));
                        if (isScrolledToBottom) scrollToBottom();
                    }
                } catch(error) { /* Im lặng khi có lỗi mạng */ }
            }

            function autoResizeTextarea() {
                messageInput.style.height = 'auto';
                messageInput.style.height = (messageInput.scrollHeight) + 'px';
            }

            sendBtn.addEventListener('click', sendText);
            messageInput.addEventListener('keydown', e => {
                if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendText(); }
            });
            attachBtn.addEventListener('click', () => imageInput.click());
            imageInput.addEventListener('change', e => {
                const file = e.target.files[0];
                if(file) {
                    const formData = new FormData();
                    formData.append('receiver_id', RECEIVER_ID);
                    formData.append('image', file);
                    handleSendMessage(formData);
                }
                e.target.value = '';
            });
            messageInput.addEventListener('input', autoResizeTextarea);

            // Khởi tạo
            scrollToBottom();
            updateMessageGroups();
            setInterval(fetchNewMessages, 3000);
        @endif
    });
</script>

</body>
</html>