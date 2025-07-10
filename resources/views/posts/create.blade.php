<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm Bài Đăng</title>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: #f4f6f8;
      display: flex;
      color: #333;
    }

    .sidebar {
      width: 260px;
      background: #fff;
      border-right: 1px solid #e0e0e0;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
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
      transition: 0.2s;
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
      gap: 10px;
    }
    .btn-side {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      justify-content: center;
    }
    .btn-green {
      background: #e0f8ed;
      color: #2e7d32;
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

    form {
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,.05);
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    label {
      font-weight: 600;
      margin-bottom: 4px;
    }

    input, select, textarea {
      padding: 10px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 100%;
    }

    .form-row {
      display: flex;
      gap: 16px;
    }

    .form-row > .form-group {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .submit-btn {
      align-self: flex-end;
      background: linear-gradient(to right, #00dbde, #fc00ff);
      color: #fff;
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }

    .alert {
      padding: 12px;
      border-radius: 6px;
    }

    .alert-success {
      background: #d4edda;
      color: #155724;
    }

    .alert-danger {
      background: #f8d7da;
      color: #721c24;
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
  <h1>Thêm Bài Đăng Mới</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="form-group">
      <label>Chọn Nhà Trọ</label>
      <select name="boarding_house_id" required>
        <option value="">-- Chọn nhà trọ --</option>
        @foreach($boardingHouses as $house)
          <option value="{{ $house->id }}">{{ $house->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label>Tiêu đề</label>
      <input name="title" value="{{ old('title') }}" required>
    </div>

    <div class="form-group">
      <label>URL Hình ảnh</label>
      <input type="url" name="image_url" value="{{ old('image_url') }}">
    </div>

    <div class="form-group">
      <label>Địa chỉ</label>
      <input name="address" value="{{ old('address') }}">
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Giá điện (VNĐ/kWh)</label>
        <input type="number" name="electricity_price" value="{{ old('electricity_price') }}">
      </div>
      <div class="form-group">
        <label>Giá nước (VNĐ/m³)</label>
        <input type="number" name="water_price" value="{{ old('water_price') }}">
      </div>
      <div class="form-group">
        <label>Chi phí khác</label>
        <input type="number" name="other_price" value="{{ old('other_price') }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Giá thuê thấp nhất</label>
        <input type="number" name="min_rent" value="{{ old('min_rent') }}">
      </div>
      <div class="form-group">
        <label>Giá thuê cao nhất</label>
        <input type="number" name="max_rent" value="{{ old('max_rent') }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Diện tích nhỏ nhất (m²)</label>
        <input type="number" name="min_area" value="{{ old('min_area') }}">
      </div>
      <div class="form-group">
        <label>Diện tích lớn nhất (m²)</label>
        <input type="number" name="max_area" value="{{ old('max_area') }}">
      </div>
    </div>

    <div class="form-group">
      <label>Loại bài đăng</label>
      <select name="type">
        <option value="1">Cho thuê</option>
        <option value="2">Bán</option>
      </select>
    </div>

    <button class="submit-btn">Đăng Bài</button>
  </form>
</div>

<script>
  lucide.createIcons();
</script>
</body>
</html>
