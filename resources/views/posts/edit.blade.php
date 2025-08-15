<!DOCTYPE html>
<html lang="vi">
<head>
  <script src="https://unpkg.com/lucide@latest"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chỉnh sửa bài viết</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background-color: #f5f7fa;
      display: flex;
      color: #333;
    }
    input, select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 100%;
      font-size: 14px;
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .main {
      flex: 1;
      padding: 40px;
      max-width: 800px;
      margin: 0 auto;
    }
    .main h1 {
      font-size: 24px;
      margin-bottom: 32px;
    }
    .submit-btn {
      padding: 12px 20px;
      background: linear-gradient(to right, #00dbde, #fc00ff);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
    }
    .submit-btn:hover {
      opacity: 0.9;
    }

    .sidebar {
      width: 260px;
      background: #fff;
      border-right: 1px solid #e0e0e0;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 100vh;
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
      transition: .2s;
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
      gap: 12px;
      margin-top: 20px;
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
    }

    .btn-side svg {
      width: 18px;
      height: 18px;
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
  <div class="profile" style="display: flex; align-items: center; gap: 8px;">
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
    <div class="max-w-6xl mx-auto py-10 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Chỉnh Sửa Bài Đăng</h1>

        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg">...</div>
        @endif

        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="bg-white shadow-md rounded-lg p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-10 gap-y-8">
                    <div class="lg:col-span-2 space-y-6">
                        <div class="form-group">
                            <label for="title" class="block text-sm font-medium text-gray-700">Tiêu đề</label>
                            <input type="text" name="title" id="title" class="mt-1 block w-full" value="{{ old('title', $post->title) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description" class="block text-sm font-medium text-gray-700">Mô tả</label>
                            <textarea id="description" name="description" rows="10" class="mt-1 block w-full" required>{{ old('description', $post->description) }}</textarea>
                        </div>
                        
                        {{-- ... các trường input khác ... --}}

@if($post->images->isNotEmpty())
<div class="form-group">
    <label class="block text-sm font-medium text-gray-700">Ảnh hiện tại</label>
    <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4" id="existing-images-container">
        @foreach($post->images as $image)
            <div class="relative group" id="existing-image-{{ $image->id }}">
                <img src="{{ asset('storage/' . $image->image_url) }}" alt="Post image" class="rounded-lg object-cover h-32 w-full">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100">
                    {{-- Sửa lại hàm onclick ở đây --}}
                    <button type="button" onclick="deleteImage(event, {{ $image->id }})" class="text-white p-2 bg-red-600 rounded-full" title="Xóa ảnh này">Xóa</button>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="form-group" id="image-upload-container">
    <label class="block text-sm font-medium text-gray-700">Thêm ảnh mới</label>
    <label class="relative flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 mt-1">
        <div class="flex flex-col items-center justify-center pt-5 pb-6">
            <i data-lucide="image-up" class="w-10 h-10 mb-3 text-gray-400"></i>
            <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Bấm để chọn</span> hoặc kéo thả ảnh</p>
        </div>
        <input id="images-upload" name="images[]" type="file" class="hidden" multiple accept="image/*">
    </label>
</div>

<div id="image-preview-container" class="hidden mt-4 form-group">
    <label class="block text-sm font-medium text-gray-700">Ảnh mới tải lên (xem trước)</label>
    <div id="image-preview" class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4"></div>
</div>

{{-- ... các trường input và nút bấm khác ... --}}

                    <div class="lg:col-span-1 space-y-6 bg-gray-50 p-6 rounded-lg border">
                        <div class="form-group">
                            <label for="boarding_house_id" class="block text-sm font-medium">Nhà trọ</label>
                            <select id="boarding_house_id" name="boarding_house_id" class="mt-1 block w-full" required>
                                @foreach($boardingHouses as $house)
                                    <option value="{{ $house->id }}" {{ old('boarding_house_id', $post->boarding_house_id) == $house->id ? 'selected' : '' }}>{{ $house->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="type" class="block text-sm font-medium">Loại tin</label>
                            <select id="type" name="type" class="mt-1 block w-full" required>
                                <option value="1" {{ old('type', $post->type) == 1 ? 'selected' : '' }}>Bán</option>
                                <option value="2" {{ old('type', $post->type) == 2 ? 'selected' : '' }}>Cho thuê</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="prices" class="block text-sm font-medium">Giá (VNĐ)</label>
                                <input type="number" name="prices" id="prices" value="{{ old('prices', $post->prices) }}" class="mt-1 block w-full">
                            </div>
                            <div class="form-group">
                                <label for="area" class="block text-sm font-medium">Diện tích (m²)</label>
                                <input type="number" step="0.1" name="area" id="area" value="{{ old('area', $post->area) }}" class="mt-1 block w-full">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 mt-8 border-t">
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('posts.index') }}" class="btn-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn-primary">Cập nhật</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
 
{{-- Đặt ở cuối file edit.blade.php, trước thẻ </body> --}}
<script>
  lucide.createIcons();
    // Hàm xử lý xóa ảnh hiện có
    function deleteImage(event, imageId) {
        // Ngăn chặn hành vi mặc định của nút bấm (nếu nó nằm trong form)
        event.preventDefault(); 
        
        if (confirm('Bạn có chắc chắn muốn xóa ảnh này?')) {
            // 1. Ẩn ảnh khỏi giao diện để người dùng biết nó đã được đánh dấu xóa
            const imageElement = document.getElementById('existing-image-' + imageId);
            if (imageElement) {
                imageElement.style.display = 'none';
            }

            // 2. Tạo một input ẩn để gửi ID của ảnh cần xóa lên server khi submit form
            const form = document.querySelector('form');
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'deleted_images[]'; // Gửi lên dưới dạng mảng
            hiddenInput.value = imageId;
            form.appendChild(hiddenInput);
        }
    }

    // Xử lý xem trước và kéo thả ảnh mới
    document.addEventListener('DOMContentLoaded', function() {
        const uploadInput = document.getElementById('images-upload');
        const previewContainer = document.getElementById('image-preview');
        const previewContainerWrapper = document.getElementById('image-preview-container');
        const dropZone = document.getElementById('image-upload-container');
        const dropZoneLabel = dropZone.querySelector('label');

        // Hàm xử lý hiển thị ảnh xem trước
        function handleFiles(files) {
            previewContainer.innerHTML = ''; // Xóa các ảnh xem trước cũ
            if (files.length > 0) {
                previewContainerWrapper.classList.remove('hidden');
            } else {
                previewContainerWrapper.classList.add('hidden');
            }

            // Chỉ cho xem trước tối đa 5 ảnh
            const filesToPreview = Array.from(files).slice(0, 5); 

            for (const file of filesToPreview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'rounded-lg object-cover h-32 w-full';
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        }
        
        // Sự kiện khi người dùng chọn file bằng cách bấm nút
        uploadInput.addEventListener('change', function(event) {
            handleFiles(event.target.files);
        });

        // Xử lý sự kiện kéo-thả
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZoneLabel.classList.add('border-blue-500');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZoneLabel.classList.remove('border-blue-500');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZoneLabel.classList.remove('border-blue-500');
            const files = e.dataTransfer.files;
            uploadInput.files = files; // Gán các file đã thả vào input
            handleFiles(files); // Gọi hàm xử lý xem trước
        });
    });
</script>
</body>
</html>
