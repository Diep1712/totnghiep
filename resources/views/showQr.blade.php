<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán hóa đơn</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f4; margin: 0; }
        .payment-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; }
        .payment-memo { color: #d9534f; font-weight: bold; background: #fdf2f2; padding: 5px 10px; border-radius: 5px; display: inline-block; margin-top: 10px;}
        .amount { font-size: 2em; font-weight: bold; margin: 10px 0; color: #333; }
        #status-text { font-weight: bold; }
        .status-pending { color: #f0ad4e; }
        .status-paid { color: #5cb85c; }
        .spinner { border: 4px solid #f3f3f3; border-top: 4px solid #3498db; border-radius: 50%; width: 20px; height: 20px; animation: spin 2s linear infinite; display: inline-block; vertical-align: middle; margin-left: 10px; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="payment-card">
        <h3>Quét mã QR để thanh toán hóa đơn</h3>
        <p>Vui lòng chuyển khoản đúng số tiền và giữ nguyên nội dung.</p>
        
        <img src="{{ $qrCodeUrl }}" alt="Mã QR thanh toán">
        
        <div class="amount">{{ number_format($totalAmount, 0, ',', '.') }} VNĐ</div>
        
        <div>Nội dung chuyển khoản: <strong class="payment-memo">{{ $paymentMemo }}</strong></div>
        
        <div id="status-checker" style="margin-top: 20px;">
            <p>
                Trạng thái: 
                <span id="status-text" class="status-pending">Đang chờ thanh toán</span>
                <span id="spinner" class="spinner"></span>
            </p>
        </div>

        <div id="success-message" style="display: none; margin-top: 20px; color: #5cb85c; font-weight: bold;">
            <h4>Thanh toán thành công!</h4>
            <p>Đang chuyển hướng bạn về trang chủ...</p>
        </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const statusText = document.getElementById('status-text');
    const statusChecker = document.getElementById('status-checker');
    const successMessage = document.getElementById('success-message');
    const spinner = document.getElementById('spinner');

    function checkStatus() {
        const url = "{{ route('bills.status', ['bill' => $bill->id]) }}";
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                // Bill::STATUS_PAID = 1
                if (data.status === 1) {
                    clearInterval(statusInterval); // Dừng kiểm tra
                    
                    statusChecker.style.display = 'none';
                    successMessage.style.display = 'block';

                    // Chuyển hướng sau 3 giây
                    setTimeout(() => {
                        window.location.href = "/"; // Thay bằng route đến trang dashboard của bạn
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Lỗi khi kiểm tra trạng thái:', error);
                clearInterval(statusInterval); // Dừng lại nếu có lỗi
            });
    }

    // Bắt đầu kiểm tra trạng thái mỗi 3 giây
    const statusInterval = setInterval(checkStatus, 3000);
});
</script>
</body>
</html>