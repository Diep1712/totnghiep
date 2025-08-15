<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Chỉnh sửa Phòng Trọ</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');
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

    .button-group {
      margin-top: auto;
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

    .btn-side i {
      width: 18px;
      height: 18px;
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

    .card {
      width: 100%;
      max-width: 620px;
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 6px 18px rgba(0,0,0,.05);
      padding: 32px;
      display: flex;
      flex-direction: column;
      gap: 22px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill,minmax(260px,1fr));
      gap: 22px;
    }

    label {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
      color: #555;
    }

    input, select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      background: #fafafa;
      font-size: 14px;
    }

    .pill-box {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      background: #fafafa;
      max-height: 140px;
      overflow: auto;
    }

    .pill input {
      display: none;
    }

    .pill span {
      display: inline-block;
      padding: 6px 16px;
      border: 1px solid #bbb;
      border-radius: 20px;
      font-size: 13px;
      color: #555;
      cursor: pointer;
      transition: .15s;
    }

    .pill input:checked + span {
      background: #009688;
      border-color: #009688;
      color: #fff;
    }

    .btn-save {
      align-self: center;
      background: #009688;
      color: #fff;
      padding: 13px 36px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,.12);
      transition: transform .15s,opacity .25s;
    }

    .btn-save:hover {
      opacity: .9;
      transform: translateY(-2px);
    }

    .btn-save:active {
      transform: translateY(0);
    }

    .alert {
      width: 100%;
      max-width: 620px;
      margin-bottom: 20px;
      padding: 14px;
      border-radius: 8px;
      font-size: 14px;
    }

    .alert-success {
      background: #e9f7ef;
      color: #1e7e34;
    }

    .alert-danger {
      background: #fdecea;
      color: #842029;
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
<main class="main">
  <h1>Chỉnh sửa: Phòng {{ $room->name }} – {{ $house->name }}</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form class="card" action="{{ route('rooms.update', [$house->id,$room->id]) }}" method="POST">
    @csrf @method('PUT')

    <div class="grid">
      <div>
        <label>Tên phòng</label>
        <input name="name" value="{{ old('name', $room->name) }}" required>
      </div>
      <div>
        <label>Diện tích (m²)</label>
        <input type="number" name="area" value="{{ old('area', $room->area) }}" min="5" required>
      </div>
      <div>
        <label>Giá phòng (VNĐ)</label>
        <input type="number" name="price" value="{{ old('price', $room->price) }}" min="0" required>
      </div>
      <div>
        <label>Sức chứa tối đa</label>
        <input type="number" name="capacity" value="{{ old('capacity',$room->capacity) }}" min="1" required>
      </div>
      <div>
        <label>Tầng</label>
        <input type="number" name="floor" value="{{ old('floor',$room->floor) }}">
      </div>
      <div>
        <label>Trạng thái</label>
        <select name="status" required>
          <option value="1" {{ old('status',$room->status)=='1'?'selected':'' }}>Còn trống</option>
          <option value="0" {{ old('status',$room->status)=='0'?'selected':'' }}>Đã thuê</option>
        </select>
      </div>
    </div>

    <!-- MULTI USER -->
    <div>
      <label>Cư dân hiện tại (tick để giữ/chọn)</label>
      <div class="pill-box">
        @php $selected = old('user_ids', $currentIds ?? []); @endphp
        @foreach($availableUsers as $u)
          <label class="pill">
            <input type="checkbox" name="user_ids[]" value="{{ $u->id }}" {{ in_array($u->id, $selected) ? 'checked' : '' }}>
            <span>{{ $u->username }}</span>
          </label>
        @endforeach
      </div>
    </div>

    <button class="btn-save" type="submit">💾 Cập nhật</button>
  </form>
</main>

<script>
  lucide.createIcons();
</script>
</body>
</html>
