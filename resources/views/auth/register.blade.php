<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng ký tài khoản - Nhà Tốt</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom styles can be added here if needed */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex-shrink-0">
                    <img src="https://static.nhatot.com/images/logo/nt_logo_doweb.png" alt="Nhà Tốt Logo" class="h-8 w-auto">
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex items-center justify-center min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md space-y-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <div class="text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900">
                        Tạo tài khoản mới
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Bắt đầu quản lý nhà trọ của bạn một cách hiệu quả.
                    </p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="mt-6 bg-red-50 border border-red-200 text-sm text-red-700 rounded-lg p-4" role="alert">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Registration Form -->
                <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="rounded-md -space-y-px">
                        <!-- Username -->
                        <div>
                            <label for="username" class="sr-only">Tên đăng nhập</label>
                            <input id="username" name="username" type="text" required class="relative block w-full appearance-none rounded-t-md border border-gray-300 px-3 py-3 text-gray-900 placeholder-gray-500 focus:z-10 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" placeholder="Tên đăng nhập" value="{{ old('username') }}">
                        </div>
                        <!-- Email -->
                        <div>
                            <label for="email" class="sr-only">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" required class="relative block w-full appearance-none border border-gray-300 px-3 py-3 text-gray-900 placeholder-gray-500 focus:z-10 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" placeholder="Địa chỉ email" value="{{ old('email') }}">
                        </div>
                        <!-- Phone -->
                        <div>
                            <label for="phone" class="sr-only">Số điện thoại</label>
                            <input id="phone" name="phone" type="tel" required class="relative block w-full appearance-none border border-gray-300 px-3 py-3 text-gray-900 placeholder-gray-500 focus:z-10 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" placeholder="Số điện thoại" value="{{ old('phone') }}">
                        </div>
                        <!-- CCCD (ID Card) - New Field -->
                        <div>
                            <label for="cccd" class="sr-only">Số CCCD</label>
                            <input id="cccd" name="cccd" type="text" class="relative block w-full appearance-none border border-gray-300 px-3 py-3 text-gray-900 placeholder-gray-500 focus:z-10 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" placeholder="Số CCCD (Không bắt buộc)" value="{{ old('cccd') }}">
                        </div>
                        <!-- Password -->
                        <div>
                            <label for="password" class="sr-only">Mật khẩu</label>
                            <input id="password" name="password" type="password" required class="relative block w-full appearance-none border border-gray-300 px-3 py-3 text-gray-900 placeholder-gray-500 focus:z-10 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" placeholder="Mật khẩu">
                        </div>
                        <!-- Password Confirmation -->
                        <div>
                            <label for="password_confirmation" class="sr-only">Xác nhận mật khẩu</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="relative block w-full appearance-none rounded-b-md border border-gray-300 px-3 py-3 text-gray-900 placeholder-gray-500 focus:z-10 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" placeholder="Xác nhận mật khẩu">
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700">Vai trò</label>
                        <select id="role" name="role" class="mt-1 block w-full rounded-md border-gray-300 py-3 pl-3 pr-10 text-base focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                            <option value="user">Người dùng (Thuê trọ)</option>
                            <option value="admin">Chủ trọ (Cho thuê)</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="group relative flex w-full justify-center rounded-md border border-transparent bg-blue-600 py-3 px-4 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Đăng ký
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200">
        <div class="mx-auto max-w-7xl py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <h4 class="text-sm font-semibold text-gray-900 tracking-wider uppercase">Tải ứng dụng Nhà Tốt</h4>
                    <div class="flex items-center space-x-4">
                        <img src="https://placehold.co/80x80/EFEFEF/333333?text=QR" alt="QR code" class="rounded-lg">
                        <div class="space-y-2">
                            <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/5/5f/Download_on_the_App_Store_Badge.svg" class="h-10" alt="App Store"></a>
                            <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" class="h-10" alt="Google Play"></a>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <h4 class="text-sm font-semibold text-gray-900 tracking-wider uppercase">Hỗ trợ khách hàng</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">Trung tâm trợ giúp</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">An toàn giao dịch</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">Liên hệ hỗ trợ</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h4 class="text-sm font-semibold text-gray-900 tracking-wider uppercase">Về Nhà Tốt</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">Giới thiệu</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">Chính sách bảo mật</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">Quy chế hoạt động</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">Giải quyết khiếu nại</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h4 class="text-sm font-semibold text-gray-900 tracking-wider uppercase">Liên kết</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">📘 Facebook</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">📺 YouTube</a></li>
                        <li><a href="#" class="text-gray-500 hover:text-gray-900">🔗 LinkedIn</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-200 pt-8 text-center">
                <p class="text-sm text-gray-500">&copy; 2025 Nhà Tốt. Một sản phẩm của Chợ Tốt.</p>
            </div>
        </div>
    </footer>

</body>
</html>
