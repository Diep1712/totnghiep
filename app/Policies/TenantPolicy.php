<?php

// FILE: app/Policies/TenantPolicy.php
// GHI CHÚ: Logic đã được cập nhật ở đây.

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TenantPolicy
{
    use HandlesAuthorization;

    /**
     * Xác định xem chủ trọ có thể xem hoặc chỉnh sửa thông tin người thuê hay không.
     *
     * @param \App\Models\User $user   Người dùng đang xác thực (chủ trọ).
     * @param \App\Models\User $tenant Người thuê đang được kiểm tra.
     * @return bool
     */
    public function update(User $user, User $tenant): bool
    {
        // Lấy danh sách ID các nhà trọ mà chủ trọ ($user) sở hữu.
        $landlordHouseIds = $user->boardingHouses()->pluck('id');

        // --- LOGIC CŨ (Gây lỗi) ---
        // return $tenant->rooms()->whereIn('boarding_house_id', $landlordHouseIds)->exists();

        // --- LOGIC MỚI (Đã sửa) ---
        // Một chủ trọ có thể cập nhật người thuê nếu:
        // 1. Người thuê đó đã ở trong một phòng thuộc sở hữu của chủ trọ.
        // HOẶC
        // 2. Người thuê đó chưa được gán vào bất kỳ phòng nào (tức là is_unassigned).

        $isInLandlordRoom = $tenant->rooms()->whereIn('boarding_house_id', $landlordHouseIds)->exists();
        $isUnassigned = $tenant->rooms()->doesntExist(); // Kiểm tra xem người thuê có phòng nào chưa

        return $isInLandlordRoom || $isUnassigned;
    }
}
