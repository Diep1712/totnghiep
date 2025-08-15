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


    :root {
            --sidebar-width: 280px;
            --primary-color: #2563eb; /* Blue 600 */
            --primary-color-dark: #1d4ed8; /* Blue 700 */
            --text-primary: #1f2937; /* Gray 800 */
            --text-secondary: #6b7280; /* Gray 500 */
            --bg-main: #f9fafb; /* Gray 50 */
            --bg-card: #ffffff;
            --border-color: #e5e7eb; /* Gray 200 */
            --success-color: #16a34a; /* Green 600 */
            --danger-color: #dc2626; /* Red 600 */
        }
        * {
            box-sizing: border-box;
            font-family: 'Be Vietnam Pro', sans-serif;
            margin: 0;
            padding: 0;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            background: var(--bg-main);
            display: flex;
            color: var(--text-primary);
        }
        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--bg-card);
            border-right: 1px solid var(--border-color);
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            left: 0;
            top: 0;
            transition: transform 0.3s ease;
        }
        .profile {
            text-align: center;
            margin-bottom: 30px;
        }
        .profile img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--border-color);
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .profile-name {
            margin-top: 12px;
            font-weight: 600;
            font-size: 18px;
            color: var(--text-primary);
        }
        .menu-section {
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            color: #374151; /* Gray 700 */
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            border-left: 3px solid transparent;
        }
        .menu-item:hover {
            background-color: #eff6ff; /* Blue 50 */
            color: var(--primary-color);
        }
        .menu-item.active {
            background-color: #eff6ff;
            color: var(--primary-color);
            font-weight: 600;
            border-left: 3px solid var(--primary-color);
        }
        .menu-item.active i {
            color: var(--primary-color);
        }
        .btn-side {
            width: 100%;
            padding: 12px 16px;
            margin-top: 10px;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        .btn-gray {
            background-color: #f3f4f6; color: #4b5563;
        }
        .btn-gray:hover {
            background-color: #e5e7eb;
        }
        /* MAIN CONTENT */
        .main {
            flex: 1;
            padding: 40px;
            margin-left: var(--sidebar-width);
        }
        .main-header {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 32px;
            color: var(--text-primary);
        }
        .btn {
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all .2s ease;
        }
        .btn-primary {
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);
        }
        .btn-primary:hover {
            background: var(--primary-color-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
        }
        .btn-secondary {
            background-color: #fff;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }
        .btn-secondary:hover {
            background-color: var(--bg-main);
            border-color: #d1d5db; /* Gray 300 */
        }
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(149, 157, 165, 0.1);
        }
        
        /* FORM STYLES */
        .form-group { margin-bottom: 0; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151; font-size: 14px; }
        .form-control {
            display: block;
            width: 100%;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.5;
            color: var(--text-primary);
            background-color: #fff;
            border: 1px solid #d1d5db; /* Gray 300 */
            border-radius: 8px;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
        .form-control:focus {
            color: var(--text-primary);
            background-color: #fff;
            border-color: var(--primary-color);
            outline: 0;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .form-error {
            color: var(--danger-color);
            margin-top: 0.5rem;
            font-size: 0.875em;
        }
        #image-upload-container label {
            transition: background-color 0.2s ease-in-out, border-color 0.2s ease-in-out;
        }
        #image-upload-container label:hover {
            border-color: var(--primary-color);
            background-color: #eff6ff;
        }

        @media(max-width:1024px) {
            .sidebar { 
                transform: translateX(-100%);
                z-index: 100;
            }
            .main { margin-left: 0; }
        }
        @media(max-width:768px) {
             .main { padding: 24px; }
        }
  </style>
</head>
<body>

<div class="sidebar">
  <div>
  @php
  $user = auth()->user();
  $avatarPath = $user ? 'storage/users/' . $user->id . '.jpg' : null;
@endphp

<div class="profile">
  <img 
    src="{{ $user && file_exists(public_path($avatarPath)) ? asset($avatarPath) : 'https://via.placeholder.com/48' }}" 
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
    <div class="max-w-6xl mx-auto py-10 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Tạo Bài Đăng Mới</h1>

        {{-- Hiển thị lỗi (giữ nguyên) --}}
        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
                <p class="font-bold">Vui lòng kiểm tra lại các lỗi sau:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-white shadow-md rounded-lg p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-10 gap-y-8">
                    <div class="lg:col-span-2 space-y-6">
                        <div class="form-group">
                            <label for="title" class="block text-sm font-medium text-gray-700">Tiêu đề bài đăng <span class="text-red-500">*</span></label>
                            <input type="text" name="title" id="title" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="{{ old('title') }}" placeholder="VD: Cho thuê phòng trọ giá rẻ, đầy đủ tiện nghi" required>
                        </div>

                        {{-- ===== SỬA TÊN CHO TEXTAREA ===== --}}
                        <div class="form-group">
                            <label for="description" class="block text-sm font-medium text-gray-700">Mô tả chi tiết <span class="text-red-500">*</span></label>
                            <textarea id="description" name="description" rows="10" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" placeholder="Mô tả chi tiết về phòng trọ, các tiện ích, quy định, khu vực xung quanh..." required>{{ old('description') }}</textarea>
                        </div>
                        {{-- ===== KẾT THÚC SỬA ===== --}}

                        <div class="form-group">
                            <label for="images-upload" class="block text-sm font-medium text-gray-700">Hình ảnh (tối đa 5 ảnh)</label>
                            <div class="mt-1">
                                <label class="relative flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Bấm để chọn</span> hoặc kéo thả ảnh</p>
                                    </div>
                                    <input id="images-upload" name="images[]" type="file" class="hidden" multiple accept="image/*">
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1 space-y-6 bg-gray-50 p-6 rounded-lg border">
                        <div class="form-group">
                            <label for="boarding_house_id" class="block text-sm font-medium text-gray-700">Đăng cho nhà trọ <span class="text-red-500">*</span></label>
                            <select id="boarding_house_id" name="boarding_house_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="" disabled {{ old('boarding_house_id') ? '' : 'selected' }}>-- Chọn nhà trọ --</option>
                                @forelse($boardingHouses as $house)
                                    <option value="{{ $house->id }}" {{ old('boarding_house_id') == $house->id ? 'selected' : '' }}>{{ $house->name }}</option>
                                @empty
                                    <option value="" disabled>Bạn chưa có nhà trọ nào.</option>
                                @endforelse
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="type" class="block text-sm font-medium text-gray-700">Loại tin đăng <span class="text-red-500">*</span></label>
                            <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="" disabled {{ old('type') ? '' : 'selected' }}>-- Chọn loại tin --</option>
                                <option value="1" {{ old('type') == '1' ? 'selected' : '' }}>Bán</option>
                                <option value="2" {{ old('type') == '2' ? 'selected' : '' }}>Cho thuê</option>
                            </select>
                        </div>
                        
                        {{-- ===== SỬA TÊN CHO INPUT GIÁ ===== --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="prices" class="block text-sm font-medium text-gray-700">Giá (VNĐ)</label>
                                <input type="number" name="prices" id="prices" value="{{ old('prices') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <div class="form-group">
                                <label for="area" class="block text-sm font-medium text-gray-700">Diện tích (m²)</label>
                                <input type="number" step="0.1" name="area" id="area" value="{{ old('area') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        </div>
                        {{-- ===== KẾT THÚC SỬA ===== --}}

                        {{-- ===== XÓA BỎ CÁC TRƯỜNG "TRẠNG THÁI" VÀ "THÔNG TIN LIÊN HỆ" ===== --}}
                    </div>
                </div>

                <div class="pt-6 mt-8 border-t border-gray-200">
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase">Hủy bỏ</a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase">Lưu lại</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
 lucide.createIcons();
        document.addEventListener('DOMContentLoaded', function() {
            const uploadInput = document.getElementById('images-upload');
            const previewContainer = document.getElementById('image-preview');
            const previewContainerWrapper = document.getElementById('image-preview-container');

            uploadInput.addEventListener('change', function(event) {
                previewContainer.innerHTML = '';
                const files = event.target.files;
                if (files.length > 0) {
                    previewContainerWrapper.classList.remove('hidden');
                } else {
                    previewContainerWrapper.classList.add('hidden');
                }
                const filesToPreview = Array.from(files).slice(0, 5);
                for (const file of filesToPreview) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewWrapper = document.createElement('div');
                        previewWrapper.className = 'relative group aspect-w-1 aspect-h-1';
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'rounded-lg object-cover h-full w-full';
                        previewWrapper.appendChild(img);
                        previewContainer.appendChild(previewWrapper);
                    }
                    reader.readAsDataURL(file);
                }
            });

            const dropZone = document.getElementById('image-upload-container');
            const dropZoneLabel = dropZone.querySelector('label');
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZoneLabel.classList.add('border-blue-500', 'bg-blue-50');
            });
            dropZone.addEventListener('dragleave', () => {
                dropZoneLabel.classList.remove('border-blue-500', 'bg-blue-50');
            });
            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZoneLabel.classList.remove('border-blue-500', 'bg-blue-50');
                const files = e.dataTransfer.files;
                uploadInput.files = files;
                uploadInput.dispatchEvent(new Event('change'));
            });
        });
</script>
</body>
</html>
