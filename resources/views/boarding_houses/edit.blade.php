<!DOCTYPE html>
<html lang="vi">
<head>
    <script src="https://unpkg.com/lucide@latest"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Nhà Trọ - {{ $house->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    {{-- CSS ĐÃ ĐƯỢC CẬP NHẬT --}}
    <style>
        :root {
            --primary-color: #2563eb; --primary-color-dark: #1d4ed8;
            --text-primary: #1f2937; --text-secondary: #6b7280; --bg-main: #f9fafb;
            --bg-card: #ffffff; --border-color: #e5e7eb; --danger-color: #dc2626;
        }
        *{box-sizing:border-box;font-family:'Inter',sans-serif}
        body{margin:0;background:var(--bg-main);display:flex;color:var(--text-primary)}

        /* ====================================================== */
        /* BẮT ĐẦU CSS SIDEBAR MỚI (TỪ MẪU THỨ HAI) */
        /* ====================================================== */
        .sidebar{width:260px;background:#fff;border-right:1px solid #e0e0e0;padding:24px;display:flex;flex-direction:column;justify-content:space-between;position:fixed;left:0;top:0;height:100vh}
        .profile{text-align:center;margin-bottom:32px}
        .profile img{width:70px;height:70px;border-radius:50%;object-fit:cover;border:2px solid var(--border-color)}
        .profile-name{margin-top:10px;font-weight:600;font-size:17px;color:#222}
        .menu-section{margin-bottom:18px}
        .section-title{font-size:12px;text-transform:uppercase;color:#888;font-weight:600;margin-bottom:10px}
        .menu-item{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;color:#333;font-size:14px;cursor:pointer;text-decoration:none;transition:.2s}
        .menu-item:hover{background:#e3f2fd;color:#1976d2}
        .menu-item.active{background:#d1eaff;color:#1565c0;font-weight:600}
        .button-group{display:flex;flex-direction:column;gap:10px}
        .btn-side{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;justify-content:center;width:100%;cursor:pointer}
        .btn-green{background:#e0f8ed;color:#2e7d32}
        .btn-green:hover{background:#c8f0dc}
        .btn-gray{background:#f0f0f0;color:#444;border:none}
        .btn-gray:hover{background:#ddd}
        /* ====================================================== */
        /* KẾT THÚC CSS SIDEBAR MỚI */
        /* ====================================================== */

        .main{flex:1;padding:40px;margin-left:260px} /* Cập nhật margin-left */
        .main-header{font-size:28px;font-weight:700;margin-bottom:32px}
        .card{background:var(--bg-card);border:1px solid var(--border-color);border-radius:12px;padding:32px;box-shadow:0 4px 12px rgba(0,0,0,.05)}
        .form-group{margin-bottom:24px}
        .form-label{display:block;margin-bottom:.5rem;font-weight:600;font-size:14px}
        .form-control{display:block;width:100%;padding:.75rem 1rem;font-size:1rem;border:1px solid #d1d5db;border-radius:8px;transition:all .15s ease-in-out}
        .form-control:focus{border-color:var(--primary-color);outline:0;box-shadow:0 0 0 3px rgba(37,99,235,.15)}
        .form-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px}
        .alert{padding:1rem;border-radius:8px;margin-bottom:24px}
        .alert-danger{background-color:#fee2e2;color:#991b1b}
        .alert-danger ul{margin:0;padding-left:20px}
        .actions{display:flex;justify-content:flex-end;gap:1rem;padding-top:24px;margin-top:24px;border-top:1px solid var(--border-color)}
        .btn{padding:10px 20px;font-weight:600;border-radius:8px;border:none;font-size:14px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px;transition:all .2s ease}
        .btn-primary{background:var(--primary-color);color:#fff}
        .btn-primary:hover{background:var(--primary-color-dark)}
        .btn-secondary{background-color:#fff;color:var(--text-primary);border:1px solid var(--border-color)}
        .btn-secondary:hover{background-color:var(--bg-main)}
        .image-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:1rem}
        .image-item{position:relative}
        .image-item img{width:100%;height:90px;object-fit:cover;border-radius:8px}
        .image-item .delete-btn{position:absolute;top:4px;right:4px;background:rgba(220,38,38,0.8);color:white;border:none;border-radius:50%;width:24px;height:24px;display:flex;align-items:center;justify-content:center;cursor:pointer;opacity:0;transition:opacity .2s ease; z-index: 10;}
        .image-item:hover .delete-btn{opacity:1}
    </style>
</head>
<body>
    {{-- ====================================================== --}}
    {{-- BẮT ĐẦU SIDEBAR MỚI --}}
    {{-- ====================================================== --}}
    <div class="sidebar">
        <div>
            <div class="profile">
                @php
                    $user = auth()->user();
                    $avatarPath = $user ? 'storage/users/' . $user->id . '.jpg' : null;
                    $hasAvatar = $avatarPath && file_exists(public_path($avatarPath));
                @endphp
                <img src="{{ $hasAvatar ? asset($avatarPath) : 'https://via.placeholder.com/70' }}" alt="avatar">
                <div class="profile-name">
                    {{ $user->first_name ?? $user->username ?? 'Khách' }}
                </div>
            </div>

            <div class="menu-section">
                <a href="#" class="menu-item">
                    <i data-lucide="layout-dashboard"></i>Trang Chủ
                </a>
            </div>

            <div class="menu-section">
                <div class="section-title">Quản Trị</div>
                <a href="{{ route('boarding-houses.index') }}" class="menu-item active">
                    <i data-lucide="home"></i>QL Nhà Trọ
                </a>
                <a href="#" class="menu-item">
                    <i data-lucide="bed-double"></i>QL Phòng
                </a>
                <a href="#" class="menu-item">
                    <i data-lucide="users"></i>QL Người Thuê
                </a>
            </div>

            <div class="menu-section">
                <div class="section-title">Đăng Bài</div>
                <a href="#" class="menu-item">
                    <i data-lucide="list"></i>QL Tin
                </a>
                <a href="#" class="menu-item">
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
    {{-- ====================================================== --}}
    {{-- KẾT THÚC SIDEBAR MỚI --}}
    {{-- ====================================================== --}}

    <div class="main">
        <h1 class="main-header">Sửa Nhà Trọ: {{ $house->name }}</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        
        <form action="{{ route('boarding-houses.update', $house->id) }}" method="POST" enctype="multipart/form-data" class="card">
            @csrf
            @method('PUT')

            {{-- Hàng chọn địa chỉ - Sẽ được điều khiển bằng AJAX --}}
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="province-select">Tỉnh/Thành phố</label>
                    <select name="province_id" id="province-select" class="form-control" required>
                        <option value="">-- Chọn Tỉnh --</option>
                        @foreach($provinces as $p)
                            <option value="{{ $p->province_id }}" {{ old('province_id', $house->address->province_id) == $p->province_id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="district-select">Quận/Huyện</label>
                    <select name="district_id" id="district-select" class="form-control" required>
                        <option value="">-- Chọn Quận --</option>
                        @foreach($districts as $d)
                            <option value="{{ $d->district_id }}" {{ old('district_id', $house->address->district_id) == $d->district_id ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="ward-select">Phường/Xã</label>
                    <select name="wards_id" id="ward-select" class="form-control" required>
                        <option value="">-- Chọn Phường --</option>
                        @foreach($wards as $w)
                            <option value="{{ $w->ward_id }}" {{ old('wards_id', $house->address->wards_id) == $w->ward_id ? 'selected' : '' }}>
                                {{ $w->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Số nhà</label>
                    <input name="house_number" class="form-control" value="{{ old('house_number', $house->address->house_number) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tên đường</label>
                    <input name="street_name" class="form-control" value="{{ old('street_name', $house->address->street_name) }}" required>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tên nhà trọ</label>
                <input name="name" class="form-control" value="{{ old('name', $house->name) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $house->description) }}</textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Giá điện (VNĐ/kWh)</label>
                    <input type="number" name="electricity_price" class="form-control" value="{{ old('electricity_price', $house->electricity_price) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Giá nước (VNĐ/m³)</label>
                    <input type="number" name="water_price" class="form-control" value="{{ old('water_price', $house->water_price) }}" required>
                </div>
                 <div class="form-group">
                    <label class="form-label">Chi phí khác</label>
                    <input type="number" name="other_price" class="form-control" value="{{ old('other_price', $house->other_price) }}" required>
                </div>
            </div>
             <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Giá thuê thấp nhất (VNĐ)</label>
                    <input type="number" name="min_rent" class="form-control" value="{{ old('min_rent', $house->min_rent) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Giá thuê cao nhất (VNĐ)</label>
                    <input type="number" name="max_rent" class="form-control" value="{{ old('max_rent', $house->max_rent) }}" required>
                </div>
            </div>
             <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Diện tích tối thiểu (m²)</label>
                    <input type="number" name="min_area" class="form-control" value="{{ old('min_area', $house->min_area) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Diện tích tối đa (m²)</label>
                    <input type="number" name="max_area" class="form-control" value="{{ old('max_area', $house->max_area) }}" required>
                </div>
            </div>

            {{-- Ảnh hiện tại và chức năng xóa --}}
            <div class="form-group">
                <label class="form-label">Ảnh hiện tại</label>
                <div class="image-list" id="existing-images-container">
                    @forelse($house->images as $img)
                        <div class="image-item" id="image-item-{{ $img->id }}">
                            <img src="{{ asset('storage/'.$img->image_url) }}" alt="image">
                            <button type="button" class="delete-btn" onclick="deleteImage(event, {{ $img->id }})">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @empty
                        <p class="text-secondary">Chưa có ảnh nào.</p>
                    @endforelse
                </div>
            </div>

            {{-- Upload ảnh mới --}}
            <div class="form-group">
                <label class="form-label">Thêm/Thay thế ảnh (tối đa 10)</label>
                <input type="file" name="images[]" class="form-control" multiple accept="image/*">
            </div>

            <div class="actions">
                <a href="{{ route('boarding-houses.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary">Cập nhật nhà trọ</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Khởi tạo icon
        lucide.createIcons();

        // Hàm xóa ảnh (thêm input ẩn để báo cho controller)
        function deleteImage(event, imageId) {
            event.preventDefault();
            if (confirm('Bạn chắc chắn muốn xóa ảnh này?')) {
                // 1. Ẩn ảnh đi
                $('#image-item-' + imageId).fadeOut();
                // 2. Thêm input ẩn vào form
                $('form').append(`<input type="hidden" name="deleted_images[]" value="${imageId}">`);
            }
        }

        // Script AJAX cho dropdown
        $(document).ready(function() {
            function loadDistricts(provinceId, selectedDistrictId = null) {
                if (provinceId) {
                    $.ajax({
                        url: `/api/districts/${provinceId}`,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            let districtSelect = $('#district-select');
                            districtSelect.empty().append('<option value="">-- Chọn Quận --</option>');
                            $('#ward-select').empty().append('<option value="">-- Chọn Phường --</option>');
                            $.each(data, function(key, value) {
                                let selected = value.district_id == selectedDistrictId ? 'selected' : '';
                                districtSelect.append(`<option value="${value.district_id}" ${selected}>${value.name}</option>`);
                            });
                        }
                    });
                }
            }
            
            function loadWards(districtId, selectedWardId = null) {
                if (districtId) {
                    $.ajax({
                        url: `/api/wards/${districtId}`,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            let wardSelect = $('#ward-select');
                            wardSelect.empty().append('<option value="">-- Chọn Phường --</option>');
                            $.each(data, function(key, value) {
                                let selected = value.ward_id == selectedWardId ? 'selected' : '';
                                wardSelect.append(`<option value="${value.ward_id}" ${selected}>${value.name}</option>`);
                            });
                        }
                    });
                }
            }

            $('#province-select').on('change', function() {
                loadDistricts($(this).val());
            });

            $('#district-select').on('change', function() {
                loadWards($(this).val());
            });
        });
    </script>
</body>
</html>