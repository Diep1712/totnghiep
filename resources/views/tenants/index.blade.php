<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách người thuê</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 16px 20px;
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

        .btn-action {
            padding: 6px 12px;
            background-color: #1976d2;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-action:hover {
            background-color: #135ba1;
        }

        .status {
            font-size: 12px;
            color: #999;
        }

        .contract-link {
            color: #007bff;
            text-decoration: underline;
        }

        .contract-link:hover {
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
      <button type="submit" class="btn-side btn-gray">
        <i data-lucide="log-out"></i> Đăng xuất
      </button>
    </form>
  </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <h1>Danh sách người thuê</h1>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
        <tr>
            <th>Tên</th>
            <th>SĐT</th>
            <th>CCCD</th>
            <th>Phòng đang thuê</th>
            <th>Hợp đồng</th>
            <th>Hành động</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($tenants as $tenant)
            <tr>
                <td>{{ $tenant->username }}</td>
                <td>{{ $tenant->phone }}</td>
                <td>{{ $tenant->cccd ?? '---' }}</td>
                <td>
                    @if ($tenant->rooms->isNotEmpty())
                        @php $room = $tenant->rooms->first(); @endphp
                        {{ $room->name }} - {{ $room->boardingHouse->name ?? '---' }}
                    @else
                        ---
                    @endif
                </td>
                <td>
                    @if ($tenant->contract)
                        <a class="contract-link" href="{{ route('contracts.show', $tenant->contract->id) }}" target="_blank">Xem</a>
                    @else
                        ---
                    @endif
                </td>
                <td>
                    <a href="{{ route('tenants.edit', $tenant->id) }}" class="btn-action">Sửa</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>
