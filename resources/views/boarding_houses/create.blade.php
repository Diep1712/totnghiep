<!DOCTYPE html>
<html lang="vi">
<head>
   <script src="https://unpkg.com/lucide@latest"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm Nhà Trọ</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    { box-sizing: border-box }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: #f4f6f8;
      display: flex;
      color: #333;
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
     .sidebar{width:260px;background:#fff;border-right:1px solid #e0e0e0;padding:24px;display:flex;flex-direction:column;justify-content:space-between}
    .profile{text-align:center;margin-bottom:32px}
    .profile img{width:70px;height:70px;border-radius:50%;background:#ddd}
    .profile-name{margin-top:10px;font-weight:600;font-size:17px;color:#222}

    .menu-section{margin-bottom:18px}
    .section-title{font-size:12px;text-transform:uppercase;color:#888;font-weight:600;margin-bottom:10px}
    .menu-item{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;color:#333;font-size:14px;cursor:pointer;text-decoration:none;transition:.2s}
    .menu-item:hover{background:#e3f2fd;color:#1976d2}
    .menu-item.active{background:#d1eaff;color:#1565c0;font-weight:600}

    .button-group{display:flex;flex-direction:column;gap:10px}
    .btn-side{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;justify-content:center}
    .btn-green{background:#e0f8ed;color:#2e7d32}
    .btn-green:hover{background:#c8f0dc}
    .btn-gray{background:#f0f0f0;color:#444;border:none;cursor:pointer}
    .btn-gray:hover{background:#ddd}
  </style>
</head>
<body>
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

  <!-- Main -->
  <div class="main">
  <h1>Thêm Nhà Trọ Mới</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  {{-- Form để chọn tỉnh / quận / phường bằng query string --}}
  {{-- Form để chọn tỉnh / quận bằng query string --}}
<form method="GET" action="{{ route('boarding-houses.create') }}">
  <div class="form-row">
    <div class="form-group">
      <label>Tỉnh/Thành phố</label>
      <select name="province_id" onchange="this.form.submit()" required>
        <option value="">-- Chọn Tỉnh --</option>
        @foreach($provinces as $p)
          <option value="{{ $p->province_id }}" {{ request('province_id') == $p->province_id ? 'selected' : '' }}>
            {{ $p->name }}
          </option>
        @endforeach
      </select>
    </div>

    @if(request('province_id'))
      <div class="form-group">
        <label>Quận/Huyện</label>
        <select name="district_id" onchange="this.form.submit()" required>
          <option value="">-- Chọn Quận --</option>
          @foreach($districts as $d)
            <option value="{{ $d->district_id }}" {{ request('district_id') == $d->district_id ? 'selected' : '' }}>
              {{ $d->name }}
            </option>
          @endforeach
        </select>
      </div>
    @endif
  </div>
</form>

{{-- Form chính --}}
<form action="{{ route('boarding-houses.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  {{-- Chỉ còn 1 dropdown Phường/Xã ở đây --}}
  <div class="form-group">
    <label>Phường/Xã</label>
    <select name="wards_id" required>
      <option value="">-- Chọn Phường --</option>
      @foreach($wards as $w)
        <option value="{{ $w->ward_id }}" {{ old('wards_id') == $w->ward_id ? 'selected' : '' }}>
          {{ $w->name }}
        </option>
      @endforeach
    </select>
  </div>

  {{-- Giữ lại tỉnh và quận để lưu khi submit --}}
  <input type="hidden" name="province_id" value="{{ request('province_id') }}">
  <input type="hidden" name="district_id" value="{{ request('district_id') }}">

    <div class="form-group">
      <label>Tên nhà trọ</label>
      <input name="name" value="{{ old('name') }}" required>
    </div>

    <div class="form-group">
      <label>Mô tả</label>
      <textarea name="description" rows="3">{{ old('description') }}</textarea>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Giá điện (VNĐ/kWh)</label>
        <input type="number" name="electricity_price" value="{{ old('electricity_price') }}" required>
      </div>
      <div class="form-group">
        <label>Giá nước (VNĐ/m³)</label>
        <input type="number" name="water_price" value="{{ old('water_price') }}" required>
      </div>
      <div class="form-group">
        <label>Chi phí khác</label>
        <input type="number" name="other_price" value="{{ old('other_price') }}">
      </div>
    </div>

   

    <div class="form-row">
      <div class="form-group">
        <label>Số nhà</label>
        <input name="house_number" value="{{ old('house_number') }}" required>
      </div>
      <div class="form-group">
        <label>Tên đường</label>
        <input name="street_name" value="{{ old('street_name') }}" required>
      </div>
      <div class="form-group">
        <label>Địa chỉ đầy đủ</label>
        <input name="full_address" value="{{ old('full_address') }}">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Diện tích tối thiểu (m²)</label>
        <input type="number" name="min_area" value="{{ old('min_area') }}" required>
      </div>
      <div class="form-group">
        <label>Diện tích tối đa (m²)</label>
        <input type="number" name="max_area" value="{{ old('max_area') }}" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Giá thuê thấp nhất (VNĐ)</label>
        <input type="number" name="min_rent" value="{{ old('min_rent') }}" required>
      </div>
      <div class="form-group">
        <label>Giá thuê cao nhất (VNĐ)</label>
        <input type="number" name="max_rent" value="{{ old('max_rent') }}" required>
      </div>
    </div>

    <div class="form-group">
      <label>Hình ảnh (tối đa 10 ảnh)</label>
      <input type="file" name="images[]" multiple accept="image/*">
    </div>

    <button class="submit-btn">Tạo Nhà Trọ</button>
  </form>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  lucide.createIcons();
</script>


</body>
</html>
