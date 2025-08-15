<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết Hóa đơn #{{ $bill->code ?? $bill->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/heroicons@1.0.6/outline/index.css">
    <style>
        /* Một vài style nhỏ để tùy chỉnh */
        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto max-w-3xl my-12 p-10 bg-white rounded-xl shadow-lg">
        <header class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Hóa đơn thanh toán</h1>
                <p class="text-gray-500 mt-1">
                    Mã hóa đơn: <span class="font-semibold text-gray-700">#{{ $bill->code ?? $bill->id }}</span>
                </p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold text-blue-600">NHÀ TỐT</div>
                <p class="text-sm text-gray-500">Đối tác cho thuê của bạn</p>
            </div>
        </header>

        <section class="grid grid-cols-2 gap-10 mb-10 text-sm">
            <div>
                <h2 class="font-bold text-gray-600 mb-2">TỪ:</h2>
                <p class="font-semibold text-gray-800">{{ $bill->landlord->name ?? 'Chủ nhà ABC' }}</p>
                <p class="text-gray-500">{{ $bill->landlord->address ?? '123 Đường XYZ, Quận 1, TP. HCM' }}</p>
                <p class="text-gray-500">{{ $bill->landlord->phone ?? '0987 654 321' }}</p>
            </div>
            <div>
                <h2 class="font-bold text-gray-600 mb-2">ĐẾN:</h2>
                <p class="font-semibold text-gray-800">{{ $bill->tenant->name ?? 'Khách thuê XYZ' }}</p>
                <p class="text-gray-500">{{ $bill->tenant->address ?? 'Phòng 404, Chung cư DEF' }}</p>
                <p class="text-gray-500">{{ $bill->tenant->email ?? 'tenant@example.com' }}</p>
            </div>
        </section>
        
        <section class="grid grid-cols-3 gap-4 mb-10 text-sm">
            <div class="bg-gray-50 p-4 rounded-lg">
                <dt class="font-semibold text-gray-600">Ngày tạo</dt>
                <dd class="text-gray-800 mt-1">{{ $bill->created_at->format('d/m/Y') }}</dd>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <dt class="font-semibold text-gray-600">Ngày hết hạn</dt>
                <dd class="text-red-500 font-bold mt-1">{{ $bill->due_date ? $bill->due_date->format('d/m/Y') : 'N/A' }}</dd>
            </div>
             <div class="bg-gray-50 p-4 rounded-lg">
                <dt class="font-semibold text-gray-600">Kỳ thanh toán</dt>
                <dd class="text-gray-800 mt-1">{{ $bill->billing_period ?? 'Tháng 08/2025' }}</dd>
            </div>
        </section>

        <section class="mb-10">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 font-semibold text-gray-600">Mô tả</th>
                        <th class="p-3 font-semibold text-gray-600 text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="p-3 text-gray-700">Tiền thuê phòng</td>
                        <td class="p-3 text-gray-800 font-mono text-right">{{ number_format($bill->room_rent ?? 0) }} đ</td>
                    </tr>
                    @foreach($bill->services ?? [] as $service)
                    <tr class="border-b">
                        <td class="p-3 text-gray-700">{{ $service['name'] }}</td>
                        <td class="p-3 text-gray-800 font-mono text-right">{{ number_format($service['price']) }} đ</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td class="p-3 font-bold text-2xl text-gray-800 text-right" colspan="1">Tổng cộng</td>
                        <td class="p-3 font-mono font-extrabold text-2xl text-blue-600 text-right">{{ number_format($bill->total_amount) }} đ</td>
                    </tr>
                </tfoot>
            </table>
        </section>

        <div class="mt-8 pt-6 border-t border-gray-200">
            @if($bill->status == \App\Models\Bill::STATUS_UNPAID || $bill->status == \App\Models\Bill::STATUS_FAILED)
                @if($bill->status == \App\Models\Bill::STATUS_FAILED)
                <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                    <strong class="font-bold">Thanh toán thất bại!</strong>
                    <span class="block sm:inline">Lý do: {{ $bill->note }}. Vui lòng thử lại.</span>
                </div>
                @endif
                <a href="{{ route('bills.pay', $bill->id) }}"
                   class="flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-center transition duration-300 shadow-md hover:shadow-lg">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Thanh toán ngay ({{ number_format($bill->total_amount) }} đ)
                </a>
            @elseif($bill->status == \App\Models\Bill::STATUS_PENDING)
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-r-lg" role="alert">
                    <p class="font-bold">Đang chờ xác nhận thanh toán</p>
                    <p>Hệ thống đang xử lý, vui lòng đợi trong giây lát. Trang sẽ tự động cập nhật khi hoàn tất.</p>
                </div>
            @elseif($bill->status == \App\Models\Bill::STATUS_PAID)
                <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-r-lg" role="alert">
                    <p class="font-bold">Đã thanh toán thành công!</p>
                    <p>Thanh toán vào lúc: {{ \Carbon\Carbon::parse($bill->payment_date)->format('H:i d/m/Y') }}</p>
                    <p>Mã giao dịch: <span class="font-mono">{{ $bill->transaction_id ?? 'N/A' }}</span></p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>