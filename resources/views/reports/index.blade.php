<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Báo cáo hệ thống</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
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

    .button-group form {
      width: 100%;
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
    }

    h1 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 32px;
    }

    h2 {
      font-size: 20px;
      margin-top: 40px;
      margin-bottom: 20px;
    }

    .report-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 24px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }

    .card h3 {
      font-size: 16px;
      color: #555;
      margin-bottom: 8px;
    }

    .card p {
      font-size: 24px;
      font-weight: bold;
      color: #1976d2;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin-top: 20px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }

    th, td {
      padding: 14px 20px;
      border-bottom: 1px solid #e0e0e0;
      text-align: left;
      font-size: 14px;
    }

    th {
      background-color: #f0f2f5;
      text-transform: uppercase;
      color: #666;
    }

    tr:hover {
      background-color: #f9fafb;
    }

    .btn-export {
      display: inline-block;
      padding: 10px 16px;
      background: #00c853;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      margin-top: 20px;
    }

    .filter-form {
      display: flex;
      gap: 12px;
      margin-bottom: 30px;
      align-items: center;
    }

    .filter-form select, .filter-form button {
      padding: 8px 12px;
      border-radius: 6px;
      font-size: 14px;
      border: 1px solid #ccc;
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
      <a href="{{ route('tenants.index') }}" class="menu-item {{ request()->routeIs('tenants.*') ? 'active' : '' }}">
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
      <a href="{{ route('bills.index') }}" class="menu-item {{ request()->routeIs('bills.*') ? 'active' : '' }}">
        <i data-lucide="file-text"></i>Hóa Đơn
      </a>
      <a href="{{ route('reports.index') }}" class="menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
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

<!-- MAIN -->
<div class="main">
  <h1>Báo cáo hệ thống</h1>

  <!-- Bộ lọc -->
  <form method="GET" action="{{ route('reports.index') }}" class="filter-form">
    <label>
      Tháng:
      <select name="month">
        <option value="">-- Tất cả --</option>
        @for ($m = 1; $m <= 12; $m++)
          <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
        @endfor
      </select>
    </label>
    <label>
      Năm:
      <select name="year">
        <option value="">-- Tất cả --</option>
        @for ($y = now()->year; $y >= 2020; $y--)
          <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
        @endfor
      </select>
    </label>
    <button type="submit" style="background: #1976d2; color: white;">Lọc</button>
  </form>

  <!-- Tổng quan -->
  <div class="report-grid">
    <div class="card"><h3>Tổng người thuê</h3><p>{{ $totalTenants }}</p></div>
    <div class="card"><h3>Tổng phòng</h3><p>{{ $totalRooms }}</p></div>
    <div class="card"><h3>Phòng đã thuê</h3><p>{{ $rentedRooms }}</p></div>
    <div class="card"><h3>Phòng trống</h3><p>{{ $vacantRooms }}</p></div>
    <div class="card"><h3>Số nhà trọ</h3><p>{{ $totalHouses }}</p></div>
    <div class="card"><h3>HĐ còn hiệu lực</h3><p>{{ $activeContracts }}</p></div>
  </div>

  <!-- Doanh thu -->
  <h2>Doanh thu theo tháng</h2>
  <canvas id="revenueChart" style="max-width: 100%; height: 320px;"></canvas>
  <p><strong>Tổng doanh thu:</strong> {{ number_format($monthlyRevenue->sum('total'), 0, ',', '.') }} đ</p>
  <p><strong>Tiền chưa thanh toán:</strong> {{ number_format($unpaidTotal, 0, ',', '.') }} đ</p>

  <!-- Xuất -->
  <a href="{{ route('reports.export') }}" class="btn-export">📥 Xuất báo cáo Excel</a>
</div>

<script>
  const ctx = document.getElementById('revenueChart').getContext('2d');
  const revenueChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: {!! json_encode($monthlyRevenue->pluck('month')->map(fn($m) => 'Tháng ' . $m)) !!},
      datasets: [{
        label: 'Doanh thu (VNĐ)',
        data: {!! json_encode($monthlyRevenue->pluck('total')) !!},
        backgroundColor: '#42a5f5'
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return value.toLocaleString('vi-VN') + ' đ';
            }
          }
        }
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(context) {
              return context.raw.toLocaleString('vi-VN') + ' đ';
            }
          }
        }
      }
    }
  });

  lucide.createIcons();
</script>
</body>
</html>
