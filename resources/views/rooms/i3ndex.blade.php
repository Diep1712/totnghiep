<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh sách Phòng Trọ</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background: #f8f9fa;
      display: flex;
      color: #333;
    }

    /* SIDEBAR */
    .sidebar {
      width: 280px;
      min-height: 100vh;
      background-color: #ffffff;
      border-right: 1px solid #e0e0e0;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .profile {
      text-align: center;
      margin-bottom: 30px;
    }

    .profile img {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: #d8d8d8;
    }

    .profile-name {
      margin-top: 12px;
      font-weight: 600;
      font-size: 18px;
      color: #333;
    }

    .menu-section {
      margin-bottom: 24px;
    }

    .section-title {
      font-size: 13px;
      font-weight: 600;
      color: #888;
      margin-bottom: 10px;
      text-transform: uppercase;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 8px;
      color: #333;
      font-size: 14px;
      cursor: pointer;
      transition: 0.2s ease;
    }

    .menu-item:hover {
      background-color: #e3f2fd;
      color: #1e88e5;
    }

    .menu-item.active {
      background-color: #d1eaff;
      color: #1976d2;
      font-weight: 600;
    }

    .button-group {
      margin-top: auto;
    }
    .btn-side i {
  width: 18px;
  height: 18px;
}

.btn-side {
  width: 100%;
  padding: 12px 16px;
  margin-bottom: 10px;
  font-weight: 600;
  font-size: 14px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 10px;
}

    .btn-green {
      background-color: #00c853;
      color: #fff;
    }

    .btn-green:hover {
      background-color: #00b34a;
    }

    .btn-gray {
      background-color: #eee;
      color: #333;
    }

    .btn-gray:hover {
      background-color: #ddd;
    }

    /* MAIN */
    .main {
      flex: 1;
      padding: 40px;
      max-width: 900px;
      margin: 0 auto;
    }

    h1 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 32px;
    }

    .rooms-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }

    .rooms-header a {
      padding: 10px 18px;
      font-size: 14px;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      background: #6c757d;
      color: #fff;
      text-decoration: none;
    }

    .rooms-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .room-card {
      background: #fff;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
    }

    .room-info {
      display: flex;
      flex-direction: column;
      gap: 4px;
      font-size: 14px;
    }

    .room-info span {
      display: block;
    }

    .room-actions {
      display: flex;
      gap: 8px;
      margin-top: 8px;
    }

    .room-actions form {
      display: inline;
    }

    .btn {
      padding: 8px 16px;
      font-size: 14px;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
    }

    .btn-delete {
      background: #e53935;
      color: #fff;
    }

    .btn-edit {
      background: #1e88e5;
      color: #fff;
    }

    .btn-history {
      background: #26a69a;
      color: #fff;
    }

    .btn:hover {
      opacity: 0.9;
    }

    @media (max-width: 600px) {
      .room-card {
        flex-direction: column;
        align-items: flex-start;
      }

      .room-actions {
        margin-top: 16px;
      }
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div>
    <!-- PROFILE -->
    <div class="profile">
  @php
    $user = auth()->user();
    $avatarPath = $user ? 'storage/users/' . $user->id . '.jpg' : null;
    $hasAvatar = $avatarPath && file_exists(public_path($avatarPath));
  @endphp

  <img 
    src="{{ $hasAvatar ? asset($avatarPath) : 'https://via.placeholder.com/48' }}" 
    alt="avatar"
    style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;"
  >

  <div class="profile-name">
    {{ $user->first_name ?? $user->username ?? 'Khách' }}
  </div>
</div>


    <!-- MENU: TRANG CHỦ -->
    <div class="menu-section">
      <a href="{{ route('user.home') }}" class="menu-item {{ request()->routeIs('user.home') ? 'active' : '' }}">
        <i data-lucide="home"></i>Trang Chủ
      </a>
    </div>

    <!-- MENU: QUẢN TRỊ -->
    <div class="menu-section">
      <div class="section-title">Quản Trị</div>
      <a href="{{ route('boarding-houses.index') }}" class="menu-item {{ request()->routeIs('boarding-houses.*') ? 'active' : '' }}">
        <i data-lucide="home"></i>QL Nhà Trọ
      </a>
      <a href="{{ route('rooms.index', session('current_house_id') ?? 1) }}" class="menu-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
        <i data-lucide="bed-double"></i>QL Phòng
      </a>
      <a href="{{ route('tenants.index') }}" class="menu-item">
        <i data-lucide="users"></i>QL Người Thuê
      </a>
    </div>

    <!-- MENU: ĐĂNG BÀI -->
    <div class="menu-section">
      <div class="section-title">Đăng Bài</div>
      <a href="{{ route('posts.index') }}" class="menu-item {{ request()->routeIs('posts.index') ? 'active' : '' }}">
        <i data-lucide="list"></i>QL Tin
      </a>
      <a href="{{ route('posts.create') }}" class="menu-item {{ request()->routeIs('posts.create') ? 'active' : '' }}">
        <i data-lucide="plus-square"></i>Đăng Tin
      </a>
    </div>

    <!-- MENU: THỐNG KÊ -->
    <div class="menu-section">
      <div class="section-title">Thống Kê</div>
      <a href="{{ route('bills.index') }}" class="menu-item">
        <i data-lucide="file-text"></i>Hóa Đơn
      </a>
      <a href="{{ route('reports.index') }}" class="menu-item">
        <i data-lucide="bar-chart"></i>Báo Cáo
      </a>
    </div>
  </div>

  <!-- BOTTOM BUTTONS -->
  <div class="button-group">
  <a href="{{ route('chat.index') }}" class="btn-side btn-green">
  <i data-lucide="message-square-dots"></i> Tin nhắn
</a>


<form method="POST" action="{{ route('logout') }}">
  @csrf
  <button type="submit" class="btn-side btn-gray">
    <i data-lucide="log-out"></i> Đăng xuất
  </button>
</form>

  </div>
</div>



<!-- MAIN -->
<div class="main">
  <h1>Danh sách Phòng Trọ – {{ $house->name }}</h1>

  <div class="rooms-header">
    <h2 style="margin:0;font-size:20px;font-weight:600">Phòng trọ</h2>
    <a href="{{ route('rooms.create', $house->id) }}">Thêm phòng</a>
  </div>

  <div class="rooms-list">
    @forelse($house->rooms as $room)
      <div class="room-card">
      <div class="room-info">
    <span><strong>Tên phòng:</strong> {{ $room->name }}</span>
    <span><strong>Diện tích:</strong> {{ $room->area }} m²</span>
    <span><strong>Số người tối đa:</strong> {{ $room->capacity }} người</span>
    
    {{-- Đã sửa: Đưa trạng thái lên cùng một dòng --}}
    <span><strong>Trạng thái:</strong> @if($room->status == 1)<span style="color: green; font-weight: bold;">Còn trống</span>@else<span style="color: red; font-weight: bold;">Đã thuê</span>@endif</span>

    <span><strong>Tiền thuê:</strong> {{ number_format($room->price, 0, ',', '.') }} VND</span>
</div>


        <div class="room-actions">
          <form action="{{ route('rooms.destroy', [$house->id,$room->id]) }}" method="POST" onsubmit="return confirm('Xóa phòng này?');">
            @csrf @method('DELETE')
            <button class="btn btn-delete">Xóa</button>
          </form>
          <a href="{{ route('rooms.edit', [$house->id,$room->id]) }}" class="btn btn-edit">Cập nhật</a>
          <a href="{{ route('rooms.payments', [$house->id,$room->id]) }}" class="btn btn-history">Lịch sử thanh toán</a>
        </div>
      </div>
    @empty
      <p>Chưa có phòng trọ nào.</p>
    @endforelse
  </div>
</div>

<script>
  lucide.createIcons();
</script>
</body>
</html>
