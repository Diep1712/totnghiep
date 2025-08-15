<!DOCTYPE html>
<html lang="vi">
<head>
  <script src="https://unpkg.com/lucide@latest"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Danh sách bài viết</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #f5f7fa;
      display: flex;
      color: #333;
    }
    .btn {
      display: block;
      width: 100%;
      padding: 10px 16px;
      border-radius: 8px;
      border: none;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      margin-top: 16px;
    }
    .btn-primary {
      background: linear-gradient(to right, #00dbde, #fc00ff);
      color: #fff;
    }
    .main {
      flex: 1;
      padding: 40px;
      max-width: 960px;
      margin: 0 auto;
    }
    .main h1 {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 24px;
      margin-bottom: 32px;
    }
    .post {
      display: flex;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
      justify-content: space-between;
      align-items: flex-start;
    }
    .post img {
      width: 140px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 20px;
    }
    .post-info {
      flex: 1;
    }
    .post-info h3 {
      font-size: 18px;
      margin: 0 0 8px;
    }
    .post-info p {
      margin: 4px 0;
      font-size: 14px;
      color: #555;
    }
    .action-buttons {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .edit-btn, .delete-btn {
      padding: 10px 16px;
      font-size: 14px;
      font-weight: 600;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .edit-btn {
      background-color: #1890ff;
      color: white;
    }
    .delete-btn {
      background: #ff4d4f;
      color: white;
    }
    .sidebar {
      width: 260px;
      background: #fff;
      border-right: 1px solid #e0e0e0;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 100vh;
    }
    .profile {
      text-align: center;
      margin-bottom: 32px;
    }
    .profile img {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      background: #ddd;
    }
    .profile-name {
      margin-top: 10px;
      font-weight: 600;
      font-size: 17px;
      color: #222;
    }
    .menu-section {
      margin-bottom: 18px;
    }
    .section-title {
      font-size: 12px;
      text-transform: uppercase;
      color: #888;
      font-weight: 600;
      margin-bottom: 10px;
    }
    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 8px;
      color: #333;
      font-size: 14px;
      cursor: pointer;
      text-decoration: none;
      transition: .2s;
    }
    .menu-item:hover {
      background: #e3f2fd;
      color: #1976d2;
    }
    .menu-item.active {
      background: #d1eaff;
      color: #1565c0;
      font-weight: 600;
    }
    .button-group {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 20px;
    }
    .btn-side {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 12px 16px;
      height: 48px;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 600;
      text-decoration: none;
      line-height: 1;
      width: 100%;
    }
    .btn-side svg {
      width: 18px;
      height: 18px;
    }
    .btn-green {
      background: #e0f8ed;
      color: #2e7d32;
      border: none;
    }
    .btn-green:hover {
      background: #c8f0dc;
    }
    .btn-gray {
      background: #f0f0f0;
      color: #444;
      border: none;
      cursor: pointer;
    }
    .btn-gray:hover {
      background: #ddd;
    }
  </style>
</head>
<body>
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
      <a href="{{ route('tenants.index') }}" class="menu-item">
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
      <button type="submit" class="btn-side btn-gray">
        <i data-lucide="log-out"></i> Đăng xuất
      </button>
    </form>
  </div>
</div>
  <div class="main">
    <h1>
      Danh sách bài viết
      <a href="{{ route('posts.create') }}" class="btn btn-primary" style="text-decoration: none; text-align: center;">+ Thêm bài viết</a>
    </h1>
    @foreach ($posts as $post)
<div class="post">
  <div style="display: flex;">

    {{-- SỬA LẠI ĐOẠN HIỂN THỊ ẢNH --}}
    @if ($post->images->isNotEmpty())
      <img src="{{ asset('storage/' . $post->images->first()->image_url) }}" alt="Ảnh bài viết">
    @else
      <img src="https://via.placeholder.com/140x100" alt="Không có ảnh">
    @endif
    {{-- KẾT THÚC SỬA --}}

    <div class="post-info">
      <h3>{{ $post->title }}</h3>
      <p><strong>Mô tả:</strong> {{ $post->description }}</p>
      <p><strong>Địa chỉ:</strong> {{ $post->boardingHouse?->address?->full_address ?? 'Chưa có' }}</p>
      <p><strong>Diện tích:</strong> {{ $post->area }} m²</p>
      <p><strong>Giá thuê:</strong> {{ number_format($post->prices) }}₫ </p>
      <p><strong>Cập nhật:</strong> {{ $post->updated_at->format('H:i d/m/Y') }}</p>
    </div>
  </div>
  <div class="action-buttons">
    <a href="{{ route('posts.edit', $post->id) }}" class="edit-btn">Sửa</a>
    <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
      @csrf
      @method('DELETE')
      <button type="submit" class="delete-btn" onclick="return confirm('Bạn có chắc muốn xóa bài này không?')">
        Xóa
      </button>
    </form>
  </div>
</div>
@endforeach

{{-- Đừng quên thêm dòng này để hiển thị các nút phân trang --}}
<div class="pagination-links" style="margin-top: 20px;">
    {{ $posts->links() }}
</div>
  </div>
<script>
  lucide.createIcons();
</script>
</body>
</html>