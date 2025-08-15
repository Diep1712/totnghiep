<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán Hóa đơn #{{ $bill->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .spinner { animation: spin 1s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="container mx-auto max-w-md my-10 p-8 bg-white rounded-lg shadow-lg text-center">

        {{-- Logic kiểm tra trạng thái ban đầu của hóa đơn --}}
        @if ($bill->status_name === 'paid')
            {{-- Nếu đã thanh toán, chỉ hiển thị thông báo thành công --}}
            <div id="payment-section" class="hidden">
                 </div>
            <div id="success-section">
                <svg class="mx-auto h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Thanh toán thành công!</h2>
                <p class="text-gray-600 mt-2">Hệ thống đã ghi nhận. Tự động chuyển hướng sau 5 giây...</p>
            </div>
        @else
            {{-- Nếu đang chờ, hiển thị khu vực thanh toán và để JavaScript xử lý --}}
            <div id="payment-section">
                <h1 class="text-2xl font-bold text-gray-800">Hoàn tất thanh toán</h1>
                <p class="text-gray-500 mt-2">Quét mã QR dưới đây bằng ứng dụng ngân hàng của bạn.</p>

                <div class="my-6">
                    <img id="qr-code-image" src="{{ $qrCodeUrl }}" alt="Mã QR thanh toán" class="mx-auto border border-gray-200 p-2 rounded-lg">
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600">Nội dung chuyển khoản (bắt buộc)</p>
                    <p class="text-lg font-bold text-red-600 tracking-wider">{{ $paymentMemo }}</p>
                    
                    <div class="border-t border-gray-200 my-3"></div>

                    <p class="text-sm text-gray-600">Số tiền cần thanh toán</p>
                    <p class="text-3xl font-bold text-blue-600">{{ number_format($totalAmount, 0, ',', '.') }} VNĐ</p>
                </div>
                
                <div id="status-checker" class="mt-6 flex items-center justify-center text-lg text-yellow-600">
                    <svg class="spinner h-6 w-6 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Đang chờ thanh toán...</span>
                </div>
            </div>

            <div id="success-section" class="hidden">
                <svg class="mx-auto h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h2 class="mt-4 text-2xl font-bold text-gray-800">Thanh toán thành công!</h2>
                <p class="text-gray-600 mt-2">Hệ thống đã ghi nhận. Tự động chuyển hướng sau 5 giây...</p>
            </div>
        @endif
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- PAYMENT STATUS CHECK LOGIC ---
        // Lấy trạng thái ban đầu và các URL từ Blade. Giả sử trạng thái mặc định là 'pending' nếu không có.
        const initialStatus = '{{ $bill->status_name ?? 'pending' }}';
        const STATUS_CHECK_URL = @json(route('bills.check', ['bill' => $bill]));
        const REDIRECT_URL = @json(route('bills.show', ['bill' => $bill]));

        // Chỉ bắt đầu kiểm tra định kỳ nếu hóa đơn chưa được thanh toán
        if (initialStatus !== 'paid') {
            const paymentSection = document.getElementById('payment-section');
            const successSection = document.getElementById('success-section');
            let statusInterval; // Khai báo biến interval ở đây

            function checkStatus() {
                // Thêm headers giống với code mẫu để đảm bảo tương thích với backend (nhận diện AJAX request)
                fetch(STATUS_CHECK_URL, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Lỗi mạng hoặc máy chủ: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Kiểm tra nếu trạng thái trả về là 'paid'
                    if (data.status_name === 'paid') {
                        // Dừng kiểm tra
                        clearInterval(statusInterval);
                        
                        // Ẩn phần thanh toán và hiển thị thông báo thành công
                        paymentSection.style.display = 'none';
                        successSection.classList.remove('hidden');
                        
                        // Chuyển hướng sau một khoảng thời gian
                        setTimeout(() => {
                            window.location.href = REDIRECT_URL;
                        }, 5000);
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi kiểm tra trạng thái:', error);
                    // Dừng kiểm tra nếu có lỗi để tránh request liên tục
                    clearInterval(statusInterval);
                    
                    // Hiển thị một thông báo lỗi đơn giản cho người dùng
                    const statusCheckerDiv = document.getElementById('status-checker');
                    if(statusCheckerDiv) {
                        statusCheckerDiv.innerHTML = '<span class="text-red-500 font-bold">Lỗi kết nối. Vui lòng tải lại trang.</span>';
                    }
                });
            }

            // Bắt đầu vòng lặp kiểm tra cứ sau 3 giây
            statusInterval = setInterval(checkStatus, 3000);

        } else {
            // Nếu hóa đơn đã được thanh toán ngay từ đầu, chỉ cần chuyển hướng
            setTimeout(() => {
                window.location.href = REDIRECT_URL;
            }, 5000);
        }
    });
    </script>
</body>
</html>