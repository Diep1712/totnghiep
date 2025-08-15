<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Tạo Hóa Đơn</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; font-family: 'Inter', sans-serif; }

    body {
      margin: 0;
      background: #f5f7fa;
      color: #333;
      display: flex;
    }

    /* SIDEBAR */
    .sidebar {
      width: 260px;
      background: #ffffff;
      border-right: 1px solid #e0e0e0;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 100vh;
    }

    .profile {
      text-align: center;
      margin-bottom: 30px;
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
      font-size: 16px;
    }

    .menu-section {
      margin-bottom: 24px;
    }

    .section-title {
      font-size: 11px;
      color: #999;
      margin-bottom: 10px;
      text-transform: uppercase;
      font-weight: bold;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 14px;
      text-decoration: none;
      color: #333;
      transition: 0.2s;
    }

    .menu-item:hover {
      background: #e3f2fd;
      color: #1976d2;
    }

    .menu-item.active {
      background: #d1eaff;
      font-weight: 600;
      color: #1565c0;
    }

    /* BUTTON GROUP */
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
      border-radius: 10px;
      font-size: 15px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.2s;
      border: none;
      width: 100%;
      cursor: pointer;
    }

    .btn-side i {
      width: 18px;
      height: 18px;
    }

    .btn-message {
      background: #e0f7fa;
      color: #006064;
    }

    .btn-message:hover {
      background: #b2ebf2;
    }

    .btn-logout {
      background: #ffe0e0;
      color: #c62828;
    }

    .btn-logout:hover {
      background: #ffcdd2;
    }

    /* MAIN */
    .main {
      flex: 1;
      padding: 40px;
      max-width: 1000px;
      margin: 0 auto;
    }

    h2 {
      font-size: 24px;
      margin-bottom: 24px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      font-weight: 600;
      margin-bottom: 6px;
      font-size: 14px;
    }

    .form-input,
    .form-select {
      padding: 10px 12px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 8px;
      background: white;
    }

    .form-footer {
      display: flex;
      justify-content: flex-end;
      margin-top: 30px;
      gap: 10px;
    }

    .btn-submit {
      background: linear-gradient(to right, #00dbde, #fc00ff);
      color: white;
      padding: 12px 20px;
      font-weight: 600;
      border-radius: 8px;
      border: none;
      cursor: pointer;
    }

    .btn-cancel {
      background: #eee;
      color: #333;
      padding: 12px 20px;
      font-weight: 600;
      border-radius: 8px;
      text-decoration: none;
      display: inline-block;
    }

    .btn-cancel:hover {
      background: #ddd;
    }

    .btn-submit:hover {
      opacity: 0.9;
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }

      .main {
        padding: 20px;
      }

      .sidebar {
        display: none;
      }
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

    <!-- Sidebar Buttons -->
    <div class="button-group">
    <a href="{{ route('chat.index') }}" class="btn-side btn-green">
  <i data-lucide="message-square-dots"></i> Tin nhắn
</a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-side btn-logout">
          <i data-lucide="log-out"></i>
          <span>Đăng xuất</span>
        </button>
      </form>
    </div>
  </div>

  <!-- MAIN CONTENT -->
 <div class="main">
  <h2>Sửa Hóa Đơn</h2>
  <form method="POST" action="{{ route('bills.update', $bill->id) }}">
    @csrf
    @method('PUT')
    <div class="form-grid">
      <div class="form-group">
        <label>Phòng</label>
        <select name="room_id" class="form-select" required>
          <option value="">-- Chọn phòng --</option>
          @foreach($rooms as $room)
            <option value="{{ $room->id }}" {{ $bill->room_id == $room->id ? 'selected' : '' }}>
              {{ $room->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Người thanh toán</label>
        <select name="payer_id" class="form-select" required>
          <option value="">-- Chọn người --</option>
          @foreach($users as $user)
            <option value="{{ $user->id }}" {{ $bill->payer_id == $user->id ? 'selected' : '' }}>
              {{ $user->first_name ?? $user->username }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label>Tiền phòng (VNĐ)</label>
        <input type="number" name="room_rent" class="form-input" value="{{ $bill->room_rent }}" required>
      </div>

      <div class="form-group">
        <label>Điện tiêu thụ (kWh)</label>
        <input type="number" name="electricity_usage" class="form-input" value="{{ $bill->electricity_usage }}" required>
      </div>

      <div class="form-group">
        <label>Giá điện (VNĐ/kWh)</label>
        <input type="number" name="electricity_price" class="form-input" value="{{ $bill->electricity_price }}" required>
      </div>

      <div class="form-group">
        <label>Nước tiêu thụ (m³)</label>
        <input type="number" name="water_usage" class="form-input" value="{{ $bill->water_usage }}" required>
      </div>

      <div class="form-group">
        <label>Giá nước (VNĐ/m³)</label>
        <input type="number" name="water_price" class="form-input" value="{{ $bill->water_price }}" required>
      </div>

      <div class="form-group">
        <label>Phạt</label>
        <input type="number" name="fine_amount" class="form-input" value="{{ $bill->fine_amount }}">
      </div>

      <div class="form-group">
        <label>Khoản khác</label>
        <input type="number" name="other_price" class="form-input" value="{{ $bill->other_price }}">
      </div>

      <div class="form-group">
        <label>Hạn thanh toán</label>
        <input type="date" name="due_date" value="{{ \Carbon\Carbon::parse($bill->due_date)->format('Y-m-d') }}">

      </div>

      <div class="form-group">
        <label>Trạng thái</label>
        <select name="status" class="form-select">
          <option value="0" {{ $bill->status == 0 ? 'selected' : '' }}>Chưa thanh toán</option>
          <option value="1" {{ $bill->status == 1 ? 'selected' : '' }}>Đã thanh toán</option>
        </select>
      </div>
    </div>

    <div class="form-footer">
      <a href="{{ route('bills.index') }}" class="btn-cancel">Hủy</a>
      <button type="submit" class="btn-submit">Cập nhật Hóa Đơn</button>
    </div>
  </form>
</div>

  <script>lucide.createIcons();</script>
</body>
</html>
