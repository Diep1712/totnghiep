<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    /**
     * Xử lý webhook từ SePay để cập nhật trạng thái hóa đơn.
     */
    public function handleSepay(Request $request)
    { 
        Log::info('Sepay Webhook Received:', $request->all());

        // Lấy dữ liệu cần thiết từ webhook
        $data = $request->only(['content', 'transferAmount', 'transferType']);

        $content = $data['content'] ?? '';
        $amount = (int) ($data['transferAmount'] ?? 0);
        $type = $data['transferType'] ?? '';

        // Chỉ xử lý giao dịch chuyển vào
        if ($type !== 'in' || $amount <= 0) {
            return response()->json(['success' => false, 'message' => 'Giao dịch không hợp lệ.']);
        }

        // Tìm bill ID từ nội dung chuyển khoản (VD: "HD123")
        preg_match('/HD(\d+)/i', $content, $matches);
        $billId = $matches[1] ?? null;

        if (!$billId) {
            Log::warning('Không tìm thấy mã hóa đơn trong nội dung.', ['content' => $content]);
            return response()->json(['success' => true, 'message' => 'Bỏ qua: Không tìm thấy mã hóa đơn.']);
        }

        // Tìm hóa đơn đang chờ thanh toán
        $bill = Bill::where('id', $billId)
                    ->where('status', 0) // pending
                    ->first();

        if (!$bill) {
            Log::info('Hóa đơn không tồn tại hoặc đã thanh toán.', ['bill_id' => $billId]);
            return response()->json(['success' => true, 'message' => 'Hóa đơn đã được xử lý hoặc không tồn tại.']);
        }

        // Tính tổng tiền cần thanh toán
        $expectedAmount = ($bill->room_rent ?? 0)
                        + (($bill->electricity_price ?? 0) * ($bill->electricity_usage ?? 0))
                        + (($bill->water_price ?? 0) * ($bill->water_usage ?? 0))
                        + ($bill->other_price ?? 0)
                        + ($bill->fine_amount ?? 0);

        if ($expectedAmount != $amount) {
            Log::error('Số tiền không khớp.', [
                'bill_id' => $billId,
                'expected' => $expectedAmount,
                'received' => $amount
            ]);

            $bill->update(['status' => -1]); // -1 = lỗi thanh toán (tuỳ định nghĩa hệ thống bạn)
            return response()->json(['success' => true, 'message' => 'Số tiền không khớp.']);
        }

        // Cập nhật trạng thái hóa đơn
        try {
            DB::transaction(function () use ($bill) {
                $bill->update([
                    'status' => 1, // Đã thanh toán
                    'payment_date' => now(),
                ]);
            });

            Log::info("Hóa đơn {$billId} đã được thanh toán thành công.");
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            Log::error('Lỗi khi cập nhật hóa đơn.', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Lỗi hệ thống.'], 500);
        }
    }
}
