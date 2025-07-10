<!DOCTYPE html>
<html lang="vi">
<head>
  <script src="https://unpkg.com/lucide@latest"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chỉnh sửa bài viết</title>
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
    input, select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 100%;
      font-size: 14px;
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .main {
      flex: 1;
      padding: 40px;
      max-width: 800px;
      margin: 0 auto;
    }
    .main h1 {
      font-size: 24px;
      margin-bottom: 32px;
    }
    .submit-btn {
      padding: 12px 20px;
      background: linear-gradient(to right, #00dbde, #fc00ff);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
    }
    .submit-btn:hover {
      opacity: 0.9;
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
      <img src="#" alt="avatar">
      <div class="profile-name">
        {{ optional(auth()->user())->first_name ?? optional(auth()->user())->username ?? 'Khách' }}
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
      <a href="#" class="menu-item">
        <i data-lucide="file-text"></i>Hóa Đơn
      </a>
      <a href="#" class="menu-item">
        <i data-lucide="bar-chart"></i>Báo Cáo
      </a>
    </div>
  </div>
  <div class="button-group">
    <a href="#" class="btn-side btn-green">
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
  <h1>Chỉnh sửa bài viết</h1>

  <form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Tiêu đề</label>
      <input type="text" name="title" value="{{ old('title', $post->title) }}" required>
    </div>

    <div class="form-group">
      <label>URL Hình ảnh</label>
      <input type="text" name="image_url" value="{{ old('image_url', $post->image_url) }}">
    </div>

    <div class="form-group">
      <label>Địa chỉ</label>
      <input type="text" name="address" value="{{ old('address', $post->address) }}">
    </div>

    <div class="form-group">
      <label>Nhà trọ</label>
      <select name="boarding_house_id">
        @foreach ($boardingHouses as $house)
          <option value="{{ $house->id }}" {{ $house->id == $post->boarding_house_id ? 'selected' : '' }}>
            {{ $house->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label>Giá điện</label>
      <input type="number" name="electricity_price" value="{{ old('electricity_price', $post->electricity_price) }}">
    </div>

    <div class="form-group">
      <label>Giá nước</label>
      <input type="number" name="water_price" value="{{ old('water_price', $post->water_price) }}">
    </div>

    <div class="form-group">
      <label>Giá thuê thấp nhất</label>
      <input type="number" name="min_rent" value="{{ old('min_rent', $post->min_rent) }}">
    </div>

    <div class="form-group">
      <label>Giá thuê cao nhất</label>
      <input type="number" name="max_rent" value="{{ old('max_rent', $post->max_rent) }}">
    </div>

    <div class="form-group">
      <label>Loại tin</label>
      <select name="type">
        <option value="1" {{ $post->type == 1 ? 'selected' : '' }}>Cho thuê</option>
        <option value="2" {{ $post->type == 2 ? 'selected' : '' }}>Bán</option>
      </select>
    </div>

    <div class="form-group">
      <label>Trạng thái</label>
      <select name="status">
        <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>Đang hiển thị</option>
        <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>Ẩn</option>
      </select>
    </div>

    <button type="submit" class="submit-btn">Cập nhật</button>
  </form>
</div>

<script>
  lucide.createIcons();
</script>
</body>
</html>
