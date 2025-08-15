<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa thông tin người thuê</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
      display: flex;
      background-color: #f4f6f8;
      color: #333;
    }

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
      text-decoration: none;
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
      text-decoration: none;
    }

    .btn-green {
      background-color: #00c853;
      color: #fff;
    }

    .btn-gray {
      background-color: #eee;
      color: #333;
    }

    .main {
      flex: 1;
      padding: 40px;
    }

    h1 {
      font-size: 24px;
      margin-bottom: 30px;
    }

    form {
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      max-width: 600px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }

    input, select {
      width: 100%;
      padding: 10px 14px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    button {
      padding: 12px 20px;
      background-color: #1976d2;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
    }

    button:hover {
      background-color: #135ba1;
    }

    .note {
      font-size: 13px;
      color: #666;
      margin-top: -12px;
      margin-bottom: 20px;
    }

    .link {
      color: #007bff;
      text-decoration: underline;
    }

    .link:hover {
      color: #0056b3;
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div>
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
    <div class="menu-section">
      <a href="{{ route('user.home') }}" class="menu-item {{ request()->routeIs('user.home') ? 'active' : '' }}">
        <i data-lucide="home"></i>Trang Chủ
      </a>
    </div>
    <div class="menu-section">
      <div class="section-title">Quản Trị</div>
      <a href="{{ route('boarding-houses.index') }}" class="menu-item {{ request()->routeIs('boarding-houses.*') ? 'active' : '' }}">
        <i data-lucide="home"></i>QL Nhà Trọ
      </a>
      <a href="{{ route('rooms.index', session('current_house_id') ?? 1) }}" class="menu-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
        <i data-lucide="bed-double"></i>QL Phòng
      </a>
      <a href="#" class="menu-item">
        <i data-lucide="users"></i>QL Người Thuê
      </a>
    </div>
    <div class="menu-section">
      <div class="section-title">Đăng Bài</div>
      <a href="{{ route('posts.index') }}" class="menu-item {{ request()->routeIs('posts.index') ? 'active' : '' }}">
        <i data-lucide="list"></i>QL Tin
      </a>
      <a href="{{ route('posts.create') }}" class="menu-item {{ request()->routeIs('posts.create') ? 'active' : '' }}">
        <i data-lucide="plus-square"></i>Đăng Tin
      </a>
    </div>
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
  <div class="button-group">
  <a href="{{ route('chat.index') }}" class="btn-side btn-green">
  <i data-lucide="message-square-dots"></i> Tin nhắn
</a>

  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn-side btn-gray" style="background-color: #f44336; color: #fff;">
      <i data-lucide="log-out"></i> Đăng xuất
    </button>
  </form>
</div>

</div>

<!-- MAIN -->
<!-- MAIN -->
<div class="main">
  <h1>Sửa thông tin người thuê</h1>

  <form method="POST" action="{{ route('tenants.update', $tenant->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label for="username">Tên người thuê</label>
    <input type="text" name="username" id="username" value="{{ old('username', $tenant->username) }}" required>

    <label for="phone">Số điện thoại</label>
    <input type="text" name="phone" id="phone" value="{{ old('phone', $tenant->phone) }}" required>

    <label for="cccd">Số CCCD</label>
    <input type="text" name="cccd" id="cccd" value="{{ old('cccd', $tenant->cccd) }}">

    <label for="room_id">Phòng đang thuê</label>
    <select name="room_id" id="room_id" required>
      <option value="">-- Chọn phòng --</option>
      @foreach ($rooms as $room)
        <option value="{{ $room->id }}"
          {{ $tenant->rooms->first()?->id === $room->id ? 'selected' : '' }}>
          {{ $room->name }} - {{ $room->boardingHouse->name ?? '---' }}
        </option>
      @endforeach
    </select>

    <label>Hợp đồng hiện tại</label>
    @if ($tenant->contract && $tenant->contract->file_path)
      <p class="note">
        <a class="link" href="{{ asset('storage/' . $tenant->contract->file_path) }}" target="_blank">Xem file PDF</a><br>
      </p>
    @else
      <p class="note">Chưa có file hợp đồng</p>
    @endif

    <label for="contract_file">Tải lên hợp đồng mới (PDF)</label>
    <input type="file" name="contract_file" id="contract_file" accept="application/pdf">
    <p class="note">Tùy chọn. Nếu bạn chọn tệp mới, tệp cũ sẽ được thay thế.</p>

    <button type="submit">Cập nhật</button>
  </form>
</div>


<script>lucide.createIcons();</script>
</body>
</html>
