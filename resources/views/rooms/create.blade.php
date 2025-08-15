<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm Phòng Trọ</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    *{box-sizing:border-box;font-family:'Inter',sans-serif}
    body{margin:0;display:flex;min-height:100vh;background:#f3f5f7;color:#333}

    /* ---------- SIDEBAR ---------- */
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

    /* ---------- MAIN ---------- */
    .main{flex:1;display:flex;flex-direction:column;align-items:center;padding:40px 24px}
    h1{font-size:22px;font-weight:700;margin-bottom:28px}

    /* ---------- FORM CARD ---------- */
    .card{width:100%;max-width:620px;background:#fff;border-radius:14px;box-shadow:0 6px 18px rgba(0,0,0,.05);padding:32px;display:flex;flex-direction:column;gap:22px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:22px}
    label{font-size:14px;font-weight:600;margin-bottom:6px;display:block;color:#555}
    input,select{width:100%;padding:10px 12px;border:1px solid #ccc;border-radius:8px;background:#fafafa;font-size:14px}

    /* ---------- PILL MULTI SELECT ---------- */
    .pill-box{display:flex;flex-wrap:wrap;gap:8px;padding:10px;border:1px solid #ccc;border-radius:8px;background:#fafafa;max-height:140px;overflow:auto}
    .pill{position:relative}
    .pill input{display:none}
    .pill span{display:inline-block;padding:6px 16px;border:1px solid #bbb;border-radius:20px;font-size:13px;color:#555;cursor:pointer;transition:.15s}
    .pill input:checked+span{background:#009688;border-color:#009688;color:#fff}

    /* ---------- SAVE BUTTON ---------- */
    .btn-save{align-self:center;background:#009688;color:#fff;padding:13px 36px;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;box-shadow:0 4px 10px rgba(0,0,0,.12);transition:transform .15s,opacity .25s}
    .btn-save:hover{opacity:.9;transform:translateY(-2px)}
    .btn-save:active{transform:translateY(0)}

    /* ---------- ALERT ---------- */
    .alert{width:100%;max-width:620px;margin-bottom:20px;padding:14px;border-radius:8px;font-size:14px}
    .alert-success{background:#e9f7ef;color:#1e7e34}
    .alert-danger{background:#fdecea;color:#842029}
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


<form method="POST" action="{{ route('logout') }}" style="width: 100%;">
  @csrf
  <button type="submit" class="btn-side btn-gray" style="width: 100%;">
    <i data-lucide="log-out"></i> Đăng xuất
  </button>
</form>
    </div>
  </div>

  <!-- MAIN -->
  <main class="main">
    <h1>Thêm phòng mới – {{ $house->name }}</h1>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger"><ul style="margin:0;padding-left:18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form class="card" action="{{ route('rooms.store', $house->id) }}" method="POST">
      @csrf

      <div class="grid">
        <div>
          <label>Tên phòng</label>
          <input name="name" value="{{ old('name') }}" placeholder="101" required>
        </div>
        <div>
          <label>Diện tích (m²)</label>
          <input type="number" name="area" value="{{ old('area') }}" min="5" required>
        </div>
        <div>
          <label>Giá phòng (VNĐ)</label>
          <input type="number" name="price" value="{{ old('price') }}" min="0" required>
        </div>
        <div>
          <label>Sức chứa tối đa</label>
          <input type="number" name="capacity" value="{{ old('capacity',4) }}" min="1" required>
        </div>
        <div>
          <label>Tầng</label>
          <input type="number" name="floor" value="{{ old('floor',1) }}" min="0">
        </div>
        <div>
          <label>Trạng thái</label>
          <select name="status" required>
            <option value="1" {{ old('status')=='1'?'selected':'' }}>Còn trống</option>
            <option value="0" {{ old('status')=='0'?'selected':'' }}>Đã thuê</option>
          </select>
        </div>
      </div>

      <!-- MULTI USER -->
      <div>
        <label>Chọn cư dân (nhiều)</label>
        <div class="pill-box">
          @foreach($users as $u)
            <label class="pill">
              <input type="checkbox" name="user_ids[]" value="{{ $u->id }}" {{ in_array($u->id, old('user_ids', [])) ? 'checked' : '' }}>
              <span>{{ $u->username }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <button class="btn-save" type="submit">💾 Lưu phòng</button>
    </form>
  </main>

  <script>lucide.createIcons();</script>
</body>
</html>
