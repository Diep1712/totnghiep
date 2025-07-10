<!DOCTYPE html>
<html lang="vi">
<head>
  <script src="https://unpkg.com/lucide@latest"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sửa Nhà Trọ</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box}
    body{margin:0;font-family:'Inter',sans-serif;background:#f4f6f8;display:flex;color:#333}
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
    .btn{padding:10px 16px;font-weight:bold;border-radius:8px;border:none;font-size:14px;cursor:pointer}
    .btn-primary{background:linear-gradient(to right,#00dbde,#fc00ff);color:#fff;margin-bottom:12px}
    .btn-secondary{background:#eee;color:#333}
    .main{flex:1;padding:40px;max-width:900px;margin:0 auto}
    h1{font-size:24px;font-weight:700;margin-bottom:32px}
    form{background:#fff;padding:24px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.05);display:flex;flex-direction:column;gap:16px}
    label{font-weight:600;margin-bottom:4px}
    input,select,textarea{padding:10px;font-size:14px;border:1px solid #ccc;border-radius:6px;width:100%}
    .form-row{display:flex;gap:16px}
    .form-row>.form-group{flex:1;display:flex;flex-direction:column}
    .submit-btn{align-self:flex-end;background:linear-gradient(to right,#00dbde,#fc00ff);color:#fff;padding:12px 24px;border:none;border-radius:8px;font-weight:bold;cursor:pointer}
    .alert{padding:12px;border-radius:6px}
    .alert-success{background:#d4edda;color:#155724}
    .alert-danger{background:#f8d7da;color:#721c24}
    .thumb-list{display:flex;gap:10px;flex-wrap:wrap}
    .thumb-list img{width:100px;height:70px;object-fit:cover;border-radius:6px;border:1px solid #ccc}
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <!-- PROFILE -->
      <div class="profile">
        <img src="#" alt="avatar">
        <div class="profile-name">
          {{ optional(auth()->user())->first_name ?? optional(auth()->user())->username ?? 'Khách' }}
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
        <a href="#" class="menu-item">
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
        <a href="#" class="menu-item">
          <i data-lucide="file-text"></i>Hóa Đơn
        </a>
        <a href="#" class="menu-item">
          <i data-lucide="bar-chart"></i>Báo Cáo
        </a>
      </div>
    </div>

    <!-- BOTTOM BUTTONS -->
    <div class="button-group">
      <a href="#" class="btn-side btn-green">
        <i data-lucide="message-square-dots"></i> Tin nhắn
      </a>

<form method="POST" action="{{ route('logout') }}" style="width: 100%;">
  @csrf
  <button type="submit" class="btn-side btn-gray" style="width: 100%;">
    <i data-lucide="log-out"></i> Đăng xuất
  </button>
</form>
    </div>
  </div>


  <!-- Main -->
  <div class="main">
    <h1>Sửa Nhà Trọ</h1>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('boarding-houses.update',$house->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label>Tên nhà trọ</label>
        <input name="name" value="{{ old('name',$house->name) }}" required>
      </div>

      <div class="form-group">
        <label>Mô tả</label>
        <textarea name="description" rows="3">{{ old('description',$house->description) }}</textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Giá điện (VNĐ/kWh)</label>
          <input type="number" name="electricity_price" value="{{ old('electricity_price',$house->electricity_price) }}" required>
        </div>
        <div class="form-group">
          <label>Giá nước (VNĐ/m³)</label>
          <input type="number" name="water_price" value="{{ old('water_price',$house->water_price) }}" required>
        </div>
        <div class="form-group">
          <label>Chi phí khác</label>
          <input type="number" name="other_price" value="{{ old('other_price',$house->other_price) }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Tỉnh/Thành phố</label>
          <select id="province" name="province_id" required>
            <option value="">-- Chọn Tỉnh --</option>
            @foreach($provinces as $p)
              <option value="{{ $p->province_id }}" {{ old('province_id',$house->address->province_id)==$p->province_id?'selected':'' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Quận/Huyện</label>
          <select id="district" name="district_id" required>
            <option value="">-- Chọn Quận --</option>
            @foreach($districts as $d)
              <option value="{{ $d->district_id }}" {{ old('district_id',$house->address->district_id)==$d->district_id?'selected':'' }}>{{ $d->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Phường/Xã</label>
          <select id="ward" name="wards_id" required>
            <option value="">-- Chọn Phường --</option>
            @foreach($wards as $w)
              <option value="{{ $w->id }}" {{ old('wards_id',$house->address->wards_id)==$w->id?'selected':'' }}>{{ $w->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Số nhà</label>
          <input name="house_number" value="{{ old('house_number',$house->address->house_number) }}" required>
        </div>
        <div class="form-group">
          <label>Tên đường</label>
          <input name="street_name" value="{{ old('street_name',$house->address->street_name) }}" required>
        </div>
        <div class="form-group">
          <label>Địa chỉ đầy đủ</label>
          <input name="full_address" value="{{ old('full_address',$house->address->full_address) }}">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Diện tích tối thiểu (m²)</label>
          <input type="number" name="min_area" value="{{ old('min_area',$house->min_area) }}" required>
        </div>
        <div class="form-group">
          <label>Diện tích tối đa (m²)</label>
          <input type="number" name="max_area" value="{{ old('max_area',$house->max_area) }}" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Giá thuê thấp nhất (VNĐ)</label>
          <input type="number" name="min_rent" value="{{ old('min_rent',$house->min_rent) }}" required>
        </div>
        <div class="form-group">
          <label>Giá thuê cao nhất (VNĐ)</label>
          <input type="number" name="max_rent" value="{{ old('max_rent',$house->max_rent) }}" required>
        </div>
      </div>

      <!-- Hiển thị ảnh hiện tại -->
      <div class="form-group">
        <label>Ảnh hiện tại</label>
        <div class="thumb-list">
          @foreach($house->images as $img)
            <img src="{{ asset('storage/'.$img->image_url) }}" alt="img">
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label>Thay ảnh (tối đa 10)</label>
        <input type="file" name="images[]" multiple accept="image/*">
      </div>

      <button class="submit-btn">Cập nhật</button>
    </form>
  </div>
<!-- Thư viện jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Tải icon nếu bạn sử dụng Lucide -->
<script>
  if (typeof lucide !== 'undefined') {
    lucide.createIcons();
  }
</script>

<!-- Load Quận/Huyện và Phường/Xã theo Tỉnh -->
<script>
  const districtEl = $('#district');
  const wardEl = $('#ward');

  // Khi chọn Tỉnh
  $('#province').on('change', function () {
    const provinceId = $(this).val();

    // Reset district & ward
    districtEl.html('<option>Đang tải…</option>');
    wardEl.html('<option value="">-- Chọn Phường --</option>');

    if (!provinceId) {
      districtEl.html('<option value="">-- Chọn Quận --</option>');
      return;
    }

    $.get(`/api/districts/${provinceId}`, function (res) {
      let html = '<option value="">-- Chọn Quận --</option>';
      res.forEach(function (district) {
        html += `<option value="${district.id}">${district.name}</option>`;
      });
      districtEl.html(html);
    });
  });

  // Khi chọn Quận
  districtEl.on('change', function () {
    const districtId = $(this).val();

    wardEl.html('<option>Đang tải…</option>');

    if (!districtId) {
      wardEl.html('<option value="">-- Chọn Phường --</option>');
      return;
    }

    $.get(`/api/wards/${districtId}`, function (res) {
      let html = '<option value="">-- Chọn Phường --</option>';
      res.forEach(function (ward) {
        html += `<option value="${ward.id}">${ward.name}</option>`;
      });
      wardEl.html(html);
    });
  });
</script>
