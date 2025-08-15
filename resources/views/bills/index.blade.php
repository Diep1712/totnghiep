<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Danh sách Hóa Đơn</title>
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
    .sidebar {
      width: 260px;
      background: #fff;
      border-right: 1px solid #e0e0e0;
      padding: 24px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .profile {
      text-align: center;
      margin-bottom: 32px;
    }
    .profile img {
      width: 70px; height: 70px;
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
      margin-bottom: 20px;
    }
    .section-title {
      font-size: 12px;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 10px;
      font-weight: 600;
    }
    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 8px;
      color: #333;
      font-size: 14px;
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
    .main {
      flex: 1;
      padding: 40px;
      max-width: 1000px;
      margin: 0 auto;
    }
    .main h1 {
      font-size: 24px;
      margin-bottom: 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .btn {
      padding: 10px 16px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      border: none;
      text-decoration: none;
    }
    .btn-primary {
      background: linear-gradient(to right, #00dbde, #fc00ff);
      color: white;
    }
    .bill-card {
      background: white;
      border-radius: 12px;
      border: 1px solid #ddd;
      padding: 20px;
      margin-bottom: 20px;
    }
    .bill-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }
    .bill-details {
      font-size: 14px;
      color: #555;
      margin-bottom: 8px;
    }
    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 600;
    }
    .badge-success {
      background: #d0f0db;
      color: #2e7d32;
    }
    .badge-warning {
      background: #fff3cd;
      color: #856404;
    }
    .bill-actions {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }
    .edit-btn, .delete-btn {
      padding: 8px 12px;
      font-size: 13px;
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
      background-color: #ff4d4f;
      color: white;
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
  transition: 0.2s;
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

.btn-side svg {
  width: 18px;
  height: 18px;
}
.button-group {
  display: flex;
  flex-direction: column;
  gap: 14px; /* Tăng khoảng cách giữa các nút */
  margin-top: 20px;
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
  <h1 style="display: flex; justify-content: space-between; align-items: center;">
    Danh sách Hóa Đơn
    <a href="{{ route('bills.create') }}" class="btn btn-primary">+ Tạo Hóa Đơn</a>
  </h1>

  @foreach($bills as $bill)
    <div class="bill-card">
      <div class="bill-header">
        <div>
          <strong>Phòng:</strong> {{ optional($bill->room)->name ?? 'Không rõ' }}
          <div class="bill-details">
            Người thanh toán: <strong>{{ optional($bill->payer)->username ?? 'Không rõ' }}</strong><br>
            Hạn thanh toán: {{ $bill->due_date ? \Carbon\Carbon::parse($bill->due_date)->format('d/m/Y') : '---' }}
          </div>
        </div>
        <div>
          <span class="badge {{ $bill->status ? 'badge-success' : 'badge-warning' }}">
            {{ $bill->status ? 'Đã thanh toán' : 'Chưa thanh toán' }}
          </span>
        </div>
      </div>

      <div class="bill-body" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; font-size: 14px; color: #444;">
        <div>💵 Tiền phòng: <strong>{{ number_format($bill->room_rent) }}₫</strong></div>
        <div>🔌 Điện: {{ $bill->electricity_usage }} kWh x {{ number_format($bill->electricity_price) }}₫</div>
        <div>🚰 Nước: {{ $bill->water_usage }} m³ x {{ number_format($bill->water_price) }}₫</div>
        <div>⚠️ Phạt: {{ number_format($bill->fine_amount) }}₫</div>
        <div>📦 Khoản khác: {{ number_format($bill->other_price) }}₫</div>
        <div>
          <strong>Tổng cộng:</strong>
          {{ number_format(
            $bill->room_rent +
            $bill->electricity_usage * $bill->electricity_price +
            $bill->water_usage * $bill->water_price +
            $bill->fine_amount +
            $bill->other_price
          ) }}₫
        </div>
      </div>

      <div class="bill-actions" style="display: flex; gap: 10px; margin-top: 12px;">
        <a href="{{ route('bills.edit', $bill->id) }}" class="edit-btn">Sửa</a>

        <form method="POST" action="{{ route('bills.destroy', $bill->id) }}">
          @csrf
          @method('DELETE')
          <button type="submit" class="delete-btn" onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</button>
        </form>

        <form method="POST" action="{{ route('bills.send_via_chat', $bill->id) }}">
  @csrf
  <button type="submit" class="edit-btn" style="background-color: #43a047;">Gửi qua tin nhắn</button>
</form>

      </div>
    </div>
  @endforeach
</div>

<script>
  lucide.createIcons();
</script>
</body>
</html>
