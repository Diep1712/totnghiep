<?php

namespace App\Policies;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RoomPolicy
{
    use HandlesAuthorization;

    // Cho phép xem danh sách các phòng TRONG một nhà trọ cụ thể
    public function viewAny(User $user, BoardingHouse $house): bool
    {
        return $user->id === $house->user_id;
    }
    
    // Cho phép tạo phòng mới TRONG một nhà trọ cụ thể
    public function create(User $user, BoardingHouse $house): bool
    {
        return $user->id === $house->user_id;
    }

    // Cho phép xem, cập nhật hoặc xóa một phòng cụ thể
    // Laravel sẽ tự động gọi policy này cho các action: view, update, delete
    public function update(User $user, Room $room): bool
    {
        // ✅ SỬA LỖI: So sánh ID của user với user_id của nhà trọ chứa phòng này.
        return $user->id === $room->boardingHouse->user_id;
    }

    public function delete(User $user, Room $room): bool
    {
        // Logic đúng: ID của người dùng phải bằng user_id của nhà trọ chứa phòng này.
        return $user->id === $room->boardingHouse->user_id;
    }
}