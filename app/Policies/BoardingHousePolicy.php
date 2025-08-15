<?php

namespace App\Policies;

use App\Models\BoardingHouse;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BoardingHousePolicy
{
    use HandlesAuthorization;

    /**
     * Xác định xem người dùng có thể xem nhà trọ hay không.
     */
    public function view(User $user, BoardingHouse $boardingHouse): bool
    {
        // Chỉ chủ sở hữu mới có quyền xem (để sửa)
        return $user->id === $boardingHouse->user_id;
    }

    /**
     * Xác định xem người dùng có thể cập nhật nhà trọ hay không.
     */
    public function update(User $user, BoardingHouse $boardingHouse): bool
    {
        // Chỉ chủ sở hữu mới có quyền cập nhật
        return $user->id === $boardingHouse->user_id;
    }

    /**
     * Xác định xem người dùng có thể xóa nhà trọ hay không.
     */
    public function delete(User $user, BoardingHouse $boardingHouse): bool
    {
        // Chỉ chủ sở hữu mới có quyền xóa
        return $user->id === $boardingHouse->user_id;
    }
}