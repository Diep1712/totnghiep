<?php

namespace App\Policies;

use App\Models\Bill;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BillPolicy
{
    use HandlesAuthorization;

    /**
     * Cho phép admin thực hiện mọi hành động.
     * Hàm này sẽ được gọi trước tất cả các hàm khác trong policy.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === 'admin') {
            return true;
        }
        return null; // Trả về null để tiếp tục kiểm tra các hàm khác
    }

    /**
     * Ai được xem danh sách hóa đơn?
     * Logic này đã được xử lý trong Controller, ở đây chỉ để trống.
     */
    public function viewAny(User $user): bool
    {
        return true; // Bất kỳ ai đăng nhập cũng có thể vào trang index, controller sẽ lọc sau
    }

    /**
     * Ai được xem MỘT hóa đơn cụ thể?
     */
    public function view(User $user, Bill $bill): bool
    {
        // Hoặc là chủ của phòng trọ, hoặc là người được gán để thanh toán
        return $bill->room->users->contains($user) || $user->id === $bill->payer_id;
    }

    /**
     * Ai được TẠO hóa đơn?
     */
    public function create(User $user): bool
    {
        // Chỉ chủ nhà (landlord) mới được tạo hóa đơn. Admin đã được cho phép ở hàm before().
        return $user->role === 'landlord';
    }

    /**
     * Ai được CẬP NHẬT hóa đơn?
     */
    public function update(User $user, Bill $bill): bool
    {
        // Chỉ chủ của phòng trọ liên quan đến hóa đơn đó mới được cập nhật
        return $bill->room->users->contains($user);
    }

    /**
     * Ai được XÓA hóa đơn?
     */
    public function delete(User $user, Bill $bill): bool
    {
        // Chỉ chủ của phòng trọ liên quan đến hóa đơn đó mới được xóa
        return $bill->room->users->contains($user);
    }

    /**
     * Ai được GỬI hóa đơn qua chat?
     */
    public function sendViaChat(User $user, Bill $bill): bool
    {
        // Chỉ chủ của phòng trọ mới được gửi
        return $bill->room->users->contains($user);
    }
}