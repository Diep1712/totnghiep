<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // Quan trọng

class PaymentController extends Controller
{
    /**
     * Hiển thị trang QR Code để thanh toán hóa đơn.
     */
    public function showQrPage(Bill $bill)
    {
        // 1. Kiểm tra quyền: Đảm bảo người dùng chỉ có thể thanh toán hóa đơn của họ
        // if ($bill->payer_id !== Auth::id()) {
        //     abort(403, 'Hành động không được phép.');
        // }

        // 2. Kiểm tra trạng thái: Nếu đã thanh toán, chuyển hướng về trang chi tiết
        if ($bill->status === Bill::STATUS_PAID) {
            return redirect()->route('bills.show', $bill->id)
                ->with('success', 'Hóa đơn này đã được thanh toán thành công.');
        }

        // 3. Cập nhật trạng thái sang "pending" để bắt đầu phiên thanh toán
        $bill->update(['status' => Bill::STATUS_PENDING]);

        // 4. Lấy tổng tiền từ accessor trong Model
        $totalAmount = $bill->total_amount;
        $paymentMemo = "TTHD{$bill->id}";
        $sepayConfig = config('services.sepay');

        // 5. Tạo link QR
        $qrCodeUrl = sprintf(
            "https://qr.sepay.vn/img?bank=%s&acc=%s&template=%s&amount=%d&des=%s",
            $sepayConfig['bank_code'],
            $sepayConfig['account_no'],
            $sepayConfig['template'],
            (int) $totalAmount,
            $paymentMemo
        );

        // 6. Trả về view với các dữ liệu cần thiết
        return view('payment.qr', [
            'bill' => $bill,
            'qrCodeUrl' => $qrCodeUrl,
            'paymentMemo' => $paymentMemo,
            'totalAmount' => $totalAmount,
        ]);
    }

    /**
     * API endpoint để Javascript kiểm tra trạng thái hóa đơn.
     */
    public function getBillStatus(Bill $bill)
    {
        // if ($bill->payer_id !== Auth::id()) {
        //     return response()->json(['error' => 'Unauthorized'], 403);
        // }
        
        // Trả về trạng thái dưới dạng JSON để Javascript xử lý
        return response()->json([
            'status' => $bill->status,
            'status_name' => $bill->status_name, // 'paid', 'pending', etc.
        ]);
    }

    /**
     * Xử lý webhook từ SePay khi có giao dịch mới.
     */
   /**
     * Xử lý webhook từ SePay khi có giao dịch mới.
     * PHIÊN BẢN ĐÃ SỬA ĐỂ KHÔNG CẬP NHẬT CỘT 'payment_method' và 'note'.
     */
    public function handleSepayWebhook(Request $request)
    {
        Log::info('Sepay Webhook Received:', $request->all());

        $data = $request->only(['content', 'transferAmount', 'transferType']);
        $content = $data['content'] ?? '';
        $amount = (int) ($data['transferAmount'] ?? 0);
        $type = $data['transferType'] ?? '';

        if ($type !== 'in' || $amount <= 0) {
            return response()->json(['success' => false, 'message' => 'Giao dịch không hợp lệ.']);
        }

        preg_match('/TTHD(\d+)/i', $content, $matches);
        $billId = $matches[1] ?? null;

        if (!$billId) {
            Log::warning('Không tìm thấy mã hóa đơn trong nội dung.', ['content' => $content]);
            return response()->json(['success' => true, 'message' => 'Bỏ qua: Không tìm thấy mã hóa đơn.']);
        }

        $bill = Bill::where('id', $billId)
            ->where('status', Bill::STATUS_PENDING)
            ->first();

        if (!$bill) {
            Log::info('Hóa đơn không tồn tại hoặc đã được xử lý.', ['bill_id' => $billId]);
            return response()->json(['success' => true, 'message' => 'Hóa đơn đã được xử lý hoặc không tồn tại.']);
        }

        // Kiểm tra số tiền có khớp không (Sử dụng accessor total_amount nếu có)
        // Giả sử model Bill của bạn có accessor getTotalAmountAttribute()
        $expectedAmount = $bill->total_amount; 
        if ($expectedAmount != $amount) {
            Log::error('Số tiền không khớp.', [
                'bill_id' => $billId,
                'expected' => $expectedAmount,
                'received' => $amount,
            ]);

            // Cập nhật trạng thái lỗi
            $bill->update([
                'status' => Bill::STATUS_FAILED, // Giả sử bạn có hằng số này
            ]);
            return response()->json(['success' => true, 'message' => 'Số tiền không khớp.']);
        }

        // Cập nhật hóa đơn
        try {
            DB::transaction(function () use ($bill) {
                $bill->update([
                    'status' => Bill::STATUS_PAID,
                    'payment_date' => now(),
                    // ĐÃ XÓA CÁC DÒNG CẬP NHẬT 'payment_method' và 'note'
                ]);
            });

            Log::info("Hóa đơn {$billId} đã được thanh toán thành công.");
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Lỗi khi cập nhật hóa đơn.', ['error' => $e->getMessage(), 'bill_id' => $billId]);
            return response()->json(['success' => false, 'message' => 'Lỗi hệ thống.'], 500);
        }
    }
}