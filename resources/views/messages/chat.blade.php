@php
    use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hộp thư | Trang Quản trị</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        :root {
            --font-family: 'Inter', sans-serif;
            --primary-color: #007bff;
            --primary-light-color: #e7f3ff;
            --text-color: #212529;
            --text-secondary-color: #6c757d;
            --bg-color: #f8f9fa;
            --sidebar-bg: #ffffff;
            --border-color: #dee2e6;
            --hover-bg: #f1f3f5;
            --sent-bg: #007bff;
            --received-bg: #e9ecef;
            --danger-color: #f44336;
        }

        /* --- Cài đặt chung & Scrollbar --- */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-family: var(--font-family); }
        body { background-color: var(--bg-color); color: var(--text-color); display: flex; height: 100vh; overflow: hidden; }
        a { text-decoration: none; color: inherit; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #aaa; }

        /* --- Layout Chính --- */
        .admin-layout { display: flex; width: 100%; height: 100%; }
        .chat-app-container { flex-grow: 1; display: flex; height: 100%; }

        /* --- Thanh Điều Hướng Chính (Bên Trái) --- */
        .main-sidebar { width: 260px; background: var(--sidebar-bg); border-right: 1px solid var(--border-color); padding: 24px; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-content { flex-grow: 1; overflow-y: auto; }
        .profile { text-align: center; margin-bottom: 30px; }
        .profile .avatar { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; margin-bottom: 12px; }
        .profile-name { font-weight: 600; font-size: 18px; }
        .menu-item { display: flex; align-items: center; gap: 12px; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 500; transition: background-color 0.2s, color 0.2s; margin-bottom: 4px; }
        .menu-item:hover { background-color: var(--hover-bg); }
        .menu-item.active { background-color: var(--primary-light-color); color: var(--primary-color); font-weight: 600; }
        .menu-item i { width: 18px; height: 18px; }
        .menu-item.active i { color: var(--primary-color); }
        .menu-section { margin-bottom: 24px; }
        .section-title { font-size: 12px; font-weight: 600; color: var(--text-secondary-color); margin-bottom: 10px; text-transform: uppercase; padding-left: 12px;}
        .logout-btn-wrapper { margin-top: auto; padding-top: 20px; }
        .logout-btn { background-color: #ffebee; color: var(--danger-color) !important; }
        .logout-btn:hover { background-color: #ffcdd2; }

        /* --- Danh sách Trò chuyện (Cột Giữa) --- */
        .conversation-sidebar { width: 340px; background: var(--sidebar-bg); border-right: 1px solid var(--border-color); display: flex; flex-direction: column; height: 100%; flex-shrink: 0; }
        .conversation-header { padding: 20px; font-size: 20px; font-weight: 600; border-bottom: 1px solid var(--border-color); flex-shrink: 0;}
        .conversation-list { flex-grow: 1; overflow-y: auto; }
        .conversation { display: flex; padding: 16px; cursor: pointer; border-bottom: 1px solid #f1f1f1; transition: background-color 0.2s; }
        .conversation:hover { background-color: var(--hover-bg); }
        .conversation.active { background-color: var(--primary-light-color); }
        .conversation .avatar { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; margin-right: 12px; }
        .conversation-details { flex-grow: 1; overflow: hidden; }
        .conversation-info { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
        .conversation-name { font-weight: 600; }
        .conversation-time { font-size: 0.75rem; color: var(--text-secondary-color); flex-shrink: 0; margin-left: 8px; }
        .last-message { font-size: 0.9rem; color: var(--text-secondary-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: flex; justify-content: space-between; align-items: center; }
        .conversation.unread .last-message, .conversation.unread .conversation-name { font-weight: 700; color: var(--text-color); }
        .unread-badge { background-color: var(--primary-color); color: #fff; font-size: 0.7rem; font-weight: 600; min-width: 20px; height: 20px; border-radius: 10px; display: flex; justify-content: center; align-items: center; padding: 0 6px; }

        /* --- Cửa sổ Chat Chính (Bên Phải) --- */
        .chat-main { flex-grow: 1; display: flex; flex-direction: column; background-color: #fdfdff; }
        .chat-main-header { display: flex; align-items: center; gap: 16px; padding: 16px 24px; border-bottom: 1px solid var(--border-color); background: var(--sidebar-bg); }
        .chat-main-header .avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .chat-main-header h3 { font-size: 1.1rem; font-weight: 600; }
        .message-list { flex-grow: 1; padding: 24px; overflow-y: auto; display: flex; flex-direction: column; gap: 4px; /* Giảm gap để tên và bubble gần nhau hơn */ }
        
        /* --- CSS MỚI: Thay đổi cho tin nhắn trong khung chat --- */
        .message {
            display: flex;
            align-items: flex-end; /* Căn avatar và bubble thẳng hàng dưới */
            gap: 10px;
            max-width: 75%;
            animation: fadeIn 0.4s ease;
        }
        .message.sent { align-self: flex-end; flex-direction: row-reverse; }
        .message.received { align-self: flex-start; }

        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .message.sent .message-avatar {
            display: none; /* Không hiển thị avatar cho tin nhắn gửi đi */
        }
        .message-content-wrapper {
            display: flex;
            flex-direction: column;
        }
        .message.received .message-content-wrapper { align-items: flex-start; }
        .message.sent .message-content-wrapper { align-items: flex-end; }
        
        .sender-name {
            font-size: 0.8rem;
            color: var(--text-secondary-color);
            margin-bottom: 4px;
            padding: 0 12px;
        }
        .message.sent .sender-name { display: none; }
        
        .message-bubble { padding: 10px 16px; border-radius: 18px; line-height: 1.6; word-wrap: break-word; }
        .message.received .message-bubble { background-color: var(--received-bg); border-top-left-radius: 6px; }
        .message.sent .message-bubble { background-color: var(--sent-bg); color: #fff; border-top-right-radius: 6px; }
        .message-bubble.image-bubble { padding: 5px; background: transparent !important; }
        .message-bubble img.chat-image { max-width: 250px; border-radius: 15px; display: block; cursor: pointer; }
        /* --- KẾT THÚC CSS MỚI --- */

        .message-input-area { display: flex; align-items: flex-start; padding: 16px 24px; border-top: 1px solid var(--border-color); gap: 12px; background-color: var(--sidebar-bg); }
        .message-input { flex-grow: 1; border: 1px solid var(--border-color); background-color: #fff; padding: 12px 18px; border-radius: 18px; outline: none; resize: none; font-family: var(--font-family); font-size: 1rem; transition: border-color 0.2s; max-height: 120px; }
        .message-input:focus { border-color: var(--primary-color); }
        .icon-btn { background: none; border: none; cursor: pointer; padding: 10px; color: var(--text-secondary-color); border-radius: 50%; transition: background-color 0.2s; }
        .icon-btn:hover { background-color: var(--hover-bg); }
        .send-btn { background-color: var(--primary-color); color: #fff; border: none; width: 44px; height: 44px; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; flex-shrink: 0; transition: transform 0.2s; align-self: flex-end; }
        .send-btn:hover { transform: scale(1.1); }
        .chat-welcome { display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%; color: var(--text-secondary-color); text-align: center; }
        .chat-welcome .feather { width: 64px; height: 64px; margin-bottom: 1.5rem; }
    </style>
</head>
<body>

<div class="admin-layout">
    <nav class="main-sidebar">
        <div class="sidebar-content">
            <div class="profile">
                @php
                    $admin = auth()->user();
                    $avatarPath = $admin ? 'storage/users/' . $admin->id . '.jpg' : null;
                    $hasAvatar = $avatarPath && file_exists(public_path($avatarPath));
                @endphp
                <img class="avatar" src="{{ $hasAvatar ? asset($avatarPath) : 'https://i.pravatar.cc/72?u=' . $admin->id }}" alt="Admin Avatar">
                <div class="profile-name">{{ $admin->name ?? 'Admin' }}</div>
            </div>

            <div class="menu-section">
                <div class="section-title">Chung</div>
                <a href="{{ route('user.home') }}" class="menu-item"><i data-feather="home"></i><span>Trang Chủ</span></a>
            </div>

            <div class="menu-section">
                <div class="section-title">Quản Trị</div>
                <a href="{{ route('boarding-houses.index') }}" class="menu-item"><i data-feather="briefcase"></i><span>QL Nhà Trọ</span></a>
                <a href="{{ route('rooms.index') }}" class="menu-item"><i data-feather="box"></i><span>QL Phòng</span></a>
                <a href="{{ route('tenants.index') }}" class="menu-item"><i data-feather="users"></i><span>QL Người Thuê</span></a>
                 <a href="{{ route('chat.index') }}" class="menu-item active"><i data-feather="message-square"></i><span>Hộp thư</span></a>
            </div>
            
            <div class="menu-section">
                <div class="section-title">Đăng Bài</div>
                <a href="{{ route('posts.index') }}" class="menu-item"><i data-feather="list"></i><span>QL Tin</span></a>
                <a href="{{ route('posts.create') }}" class="menu-item"><i data-feather="plus-square"></i><span>Đăng Tin</span></a>
            </div>

            <div class="menu-section">
                <div class="section-title">Thống Kê</div>
                <a href="{{ route('bills.index') }}" class="menu-item"><i data-feather="file-text"></i><span>Hóa Đơn</span></a>
                <a href="{{ route('reports.index') }}" class="menu-item"><i data-feather="bar-chart-2"></i><span>Báo Cáo</span></a>
            </div>
        </div>
        
        <div class="logout-btn-wrapper">
            <a href="#" class="menu-item logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i data-feather="log-out"></i><span>Đăng xuất</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </nav>

    <div class="chat-app-container">
        <aside class="conversation-sidebar">
            <div class="conversation-header">Hộp thư</div>
            <div class="conversation-list">
                @forelse($users as $convUser)
                    @php
                        $convAvatarPath = 'storage/users/' . $convUser->id . '.jpg';
                        $convHasAvatar = file_exists(public_path($convAvatarPath));
                    @endphp
                    <a href="{{ route('chat.index', ['receiverId' => $convUser->id]) }}" class="conversation {{ ($receiver && $receiver->id == $convUser->id) ? 'active' : '' }} {{ $convUser->unread_count > 0 ? 'unread' : '' }}">
                        <img src="{{ $convHasAvatar ? asset($convAvatarPath) : 'https://i.pravatar.cc/48?u=' . $convUser->id }}" alt="{{ $convUser->name }}" class="avatar">
                        <div class="conversation-details">
                            <div class="conversation-info">
                                <span class="conversation-name">{{ $convUser->name }}</span>
                                @if($convUser->last_message)
                                <span class="conversation-time">{{ $convUser->last_message->created_at->diffForHumans(null, true) }}</span>
                                @endif
                            </div>
                            <div class="last-message">
                                <span>
                                    @if ($convUser->last_message)
                                        @if ($convUser->last_message->sender_id == auth()->id()) Bạn: @endif
                                        @if ($convUser->last_message->type === 'image') <i data-feather="image" style="width:14px; height:14px; margin-right:4px; vertical-align: middle;"></i>Hình ảnh @else {{ Str::limit(e($convUser->last_message->content), 25) }} @endif
                                    @else
                                        Bắt đầu trò chuyện...
                                    @endif
                                </span>
                                @if($convUser->unread_count > 0)
                                    <span class="unread-badge">{{ $convUser->unread_count }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <p style="text-align: center; color: #999; padding: 20px;">Chưa có cuộc trò chuyện nào.</p>
                @endforelse
            </div>
        </aside>

        <main class="chat-main">
            @if($receiver)
                <header class="chat-main-header">
                    @php
                        $receiverAvatarPath = 'storage/users/' . $receiver->id . '.jpg';
                        $receiverHasAvatar = file_exists(public_path($receiverAvatarPath));
                    @endphp
                    <img src="{{ $receiverHasAvatar ? asset($receiverAvatarPath) : 'https://i.pravatar.cc/40?u=' . $receiver->id }}" alt="{{ $receiver->name }}" class="avatar">
                    <h3>{{ $receiver->name }}</h3>
                </header>

                <div class="message-list" id="message-list">
                    @foreach($messages as $message)
                         @php
                            $isReceived = $message->sender_id != auth()->id();
                            $sender = $message->sender; // Lấy thông tin người gửi đã được eager load
                            $senderAvatarPath = $isReceived && $sender ? 'storage/users/' . $sender->id . '.jpg' : null;
                            $senderHasAvatar = $senderAvatarPath && file_exists(public_path($senderAvatarPath));
                         @endphp
                        <div class="message {{ $isReceived ? 'received' : 'sent' }}" data-message-id="{{ $message->id }}">
                            @if($isReceived)
                                <img src="{{ $senderHasAvatar ? asset($senderAvatarPath) : 'https://i.pravatar.cc/32?u=' . $sender->id }}" alt="{{ $sender->name }}" class="message-avatar">
                            @endif
                            <div class="message-content-wrapper">
                                @if($isReceived)
                                    <div class="sender-name">{{ $sender->name }}</div>
                                @endif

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
                        </div>
                    @endforeach
                </div>

                <footer class="message-input-area">
                    <input type="file" id="image-input" hidden accept="image/*">
                    <button class="icon-btn" id="attach-btn" title="Đính kèm ảnh"><i data-feather="paperclip"></i></button>
                    <textarea id="message-input" class="message-input" placeholder="Nhập tin nhắn..." rows="1"></textarea>
                    <button id="send-btn" class="send-btn" title="Gửi tin nhắn"><i data-feather="send"></i></button>
                </footer>
            @else
                <div class="chat-welcome">
                    <i data-feather="message-square"></i>
                    <h4>Chào mừng đến với Hộp thư</h4>
                    <p>Chọn một cuộc trò chuyện từ danh sách bên trái để bắt đầu.</p>
                </div>
            @endif
        </main>
    </div>
</div>

<script>
    feather.replace();

    @if($receiver)
      document.addEventListener('DOMContentLoaded', () => {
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

          function scrollToBottom() {
              if (messageList) {
                  messageList.scrollTop = messageList.scrollHeight;
              }
          }

          // THAY ĐỔI LỚN: Hàm này được viết lại hoàn toàn để tạo cấu trúc HTML mới
          function createMessageElement(msg) {
              if (!msg || !msg.sender) return null; // Guard clause

              const isReceived = msg.sender_id != CURRENT_USER_ID;

              const msgContainer = document.createElement('div');
              msgContainer.className = `message ${isReceived ? 'received' : 'sent'}`;
              msgContainer.dataset.messageId = msg.id;

              // 1. Tạo Avatar (chỉ cho tin nhắn nhận)
              let avatarHtml = '';
              if (isReceived) {
                  const avatarSrc = `${BASE_URL}/storage/users/${msg.sender.id}.jpg`;
                  const avatarFallback = `https://i.pravatar.cc/32?u=${msg.sender.id}`;
                  avatarHtml = `<img src="${avatarSrc}" onerror="this.onerror=null; this.src='${avatarFallback}';" alt="${msg.sender.name}" class="message-avatar">`;
              }
              
              // 2. Tạo nội dung tin nhắn (Tên + Bubble)
              const senderNameHtml = isReceived ? `<div class="sender-name">${msg.sender.name}</div>` : '';
              
              let bubbleHtml = '';
              if (msg.type === 'image') {
                  bubbleHtml = `<div class="message-bubble image-bubble">
                                  <a href="${BASE_URL}/storage/${msg.content}" target="_blank">
                                      <img src="${BASE_URL}/storage/${msg.content}" class="chat-image" alt="Hình ảnh">
                                  </a>
                               </div>`;
              } else {
                  const content = msg.content.replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\n/g, '<br>');
                  bubbleHtml = `<div class="message-bubble">${content}</div>`;
              }

              const contentWrapperHtml = `
                  <div class="message-content-wrapper">
                      ${senderNameHtml}
                      ${bubbleHtml}
                  </div>
              `;
              
              // 3. Ghép lại và trả về
              msgContainer.innerHTML = avatarHtml + contentWrapperHtml;
              return msgContainer;
          }

          function appendMessage(msg) {
              if(!messageList || !msg) return;
              if (!document.querySelector(`.message[data-message-id='${msg.id}']`)) {
                const msgElement = createMessageElement(msg);
                if(msgElement) { // Chỉ append nếu element được tạo thành công
                    messageList.appendChild(msgElement);
                }
              }
          }
          
          async function handleSendMessage(formData) {
              messageInput.value = '';
              messageInput.style.height = 'auto';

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
                  } else if (data.status !== 'success') {
                      alert('Lỗi: ' + data.message);
                  }
              } catch (error) {
                  console.error("Lỗi gửi tin nhắn:", error);
                  alert('Không thể gửi tin nhắn. Vui lòng thử lại.');
              }
          }
          
          // Các hàm còn lại giữ nguyên
          function sendText() {
              const content = messageInput.value.trim();
              if (content === '') return;
              const formData = new FormData();
              formData.append('receiver_id', RECEIVER_ID);
              formData.append('content', content);
              handleSendMessage(formData);
          }

          function sendImage(file) {
              if (!file) return;
              const formData = new FormData();
              formData.append('receiver_id', RECEIVER_ID);
              formData.append('image', file);
              handleSendMessage(formData);
          }

          async function fetchNewMessages() {
              if (!messageList) return;
              const lastMessage = messageList.querySelector('.message:last-child');
              const lastMessageId = lastMessage ? lastMessage.dataset.messageId : 0;
              
              try {
                  const response = await fetch(`${GET_MESSAGES_BASE_URL}?last_message_id=${lastMessageId}`);
                  const newMessages = await response.json();
                  
                  if (newMessages.length > 0) {
                      const isScrolledToBottom = messageList.scrollHeight - messageList.clientHeight <= messageList.scrollTop + 50;
                      newMessages.forEach(msg => {
                          appendMessage(msg);
                      });
                      if(isScrolledToBottom) {
                        scrollToBottom();
                      }
                  }
              } catch(error) { /* Im lặng khi có lỗi mạng */ }
          }

          function autoResizeTextarea() {
              messageInput.style.height = 'auto';
              messageInput.style.height = messageInput.scrollHeight + 'px';
          }

          sendBtn.addEventListener('click', sendText);
          messageInput.addEventListener('keydown', e => {
              if (e.key === 'Enter' && !e.shiftKey) {
                  e.preventDefault();
                  sendText();
              }
          });
          attachBtn.addEventListener('click', () => imageInput.click());
          imageInput.addEventListener('change', e => {
              const file = e.target.files[0];
              if(file) sendImage(file);
              e.target.value = '';
          });
          messageInput.addEventListener('input', autoResizeTextarea);

          scrollToBottom();
          setInterval(fetchNewMessages, 3000);
      });
    @endif
</script>
</body>
</html>