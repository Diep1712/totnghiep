<?php

namespace App\Http\Controllers;
use App\Models\BoardingHouse;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB; 


class RoomController extends Controller
{
 public function create(BoardingHouse $house)
{
    // Chỉ lấy user thường, bỏ admin/nhân viên v.v.
    $users = User::where('role', 'user')
                 ->orderBy('username')
                 ->get();

    return view('rooms.create', compact('house', 'users'));
}

public function store(Request $r, BoardingHouse $house)
{
    $data = $r->validate([
        'name'      => 'required|string|max:50',
        'area'      => 'required|integer|min:5',
        'price'     => 'required|integer|min:0',
        'capacity'  => 'required|integer|min:1|max:20',
        'floor'     => 'nullable|integer|min:0|max:200',
        'status'    => 'required|boolean',
        'user_ids'  => 'array',             // ⬅️ mảng ID từ checkbox
        'user_ids.*'=> 'exists:users,id',
    ]);

    DB::transaction(function () use ($house, $data) {

        // 1. tạo phòng
        $room = $house->rooms()->create($data);

        // 2. nếu có cư dân → gắn pivot
        if (!empty($data['user_ids'])) {
            $pivot = collect($data['user_ids'])
                        ->mapWithKeys(fn($id) => [$id => ['status' => 1]])
                        ->toArray();

            // insert vào room_users
            $room->users()->syncWithoutDetaching($pivot);
        }
    });

    return redirect()
           ->route('boarding-houses.edit', $house->id)
           ->with('success', 'Đã thêm phòng và gán cư dân!');
}

   

   
    public function index(BoardingHouse $house)   // Laravel tự bind ID 19
    {
        $house->load('rooms');                    // lấy danh sách phòng

        return view('rooms.index', compact('house'));
    }


public function edit(BoardingHouse $house, Room $room)
{
    // Bảo vệ: phòng phải thuộc đúng nhà trọ
    if ($room->boarding_house_id !== $house->id) {
        return redirect()->route('houses.index')->with('error', 'Phòng này không thuộc nhà trọ bạn đang quản lý!');
    }

    // Lấy danh sách người dùng
    $users = User::where('role', 'user')->orderBy('username')->get();

    return view('rooms.edit', compact('house', 'room', 'users'));
}


public function update(Request $request, BoardingHouse $house, Room $room)
{
    // bảo đảm phòng thuộc đúng nhà
    abort_unless($room->boarding_house_id === $house->id, 404);

    /* ----------- Validate ----------- */
    $data = $request->validate([
        'name'      => 'required|string|max:50',
        'area'      => 'required|numeric|min:5',
        'price'     => 'required|numeric|min:0',
        'capacity'  => 'required|integer|min:1|max:20',
        'floor'     => 'nullable|integer|min:0|max:200',
        'status'    => 'required|boolean',
        'user_ids'  => 'array',              // ⬅️ mảng checkbox
        'user_ids.*'=> 'exists:users,id',
    ]);

    /* ----------- Cập nhật + Sync cư dân trong 1 transaction ----------- */
    DB::transaction(function () use ($room, $data) {

        // 1. cập nhật các cột của phòng
        $room->update($data);

        // 2. đồng bộ danh sách cư dân
        $pivot = collect($data['user_ids'] ?? [])   // bỏ trống nếu không tick ai
                    ->mapWithKeys(fn($id) => [$id => ['status' => 1]])
                    ->toArray();

        // user bị bỏ tick sẽ bị DETACH; user mới tick sẽ ATTACH
        $room->users()->sync($pivot);
    });

    return redirect()
            ->route('rooms.index', $house->id)
            ->with('success', 'Đã cập nhật phòng & cư dân!');
}

    public function destroy(BoardingHouse $house, Room $room)
    {
        abort_unless($room->boarding_house_id === $house->id, 404);

        $room->delete();

        return redirect()
            ->route('rooms.index', $house->id)
            ->with('success', 'Đã xoá phòng!');
    }

     public function payments(BoardingHouse $house, Room $room)
    {
        abort_unless($room->boarding_house_id === $house->id, 404);

        // Lấy danh sách payment của phòng (giả sử có quan hệ payments())
        // Nếu chưa khai báo, dùng truy vấn thủ công như bên dưới
        // $payments = $room->payments()->latest()->get();

        $payments = Payment::where('room_id', $room->id)
                           ->orderByDesc('paid_at')   // sắp xếp ngày thanh toán mới nhất
                           ->get();

        return view('rooms.payments', [
            'house'    => $house,
            'room'     => $room,
            'payments' => $payments,
        ]);
    }
}
