<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
// ✅ BƯỚC 1: Thêm use statement cho trait AuthorizesRequests
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RoomController extends Controller
{
    // ✅ BƯỚC 2: Sử dụng trait trong class
    use AuthorizesRequests;

    /**
     * Hiển thị danh sách các nhà trọ để người dùng chọn.
     */
    public function index()
    {
        // ✅ CHỈ LẤY NHÀ TRỌ CỦA USER ĐANG ĐĂNG NHẬP
        $houses = BoardingHouse::where('user_id', Auth::id())
            ->with([
                'user:id,first_name',
                'images:id,imageable_id,image_url',
                'address.ward:ward_id,name',
                'address.district:district_id,name',
            ])->latest('updated_at')->get();

        return view('rooms.index', compact('houses'));
    }

    /**
     * Hiển thị danh sách các phòng của một nhà trọ cụ thể.
     * (Tương đương hàm i3ndex ban đầu của bạn)
     */
    public function i3ndex(BoardingHouse $house)
    {
        // ✅ KIỂM TRA QUYỀN: User có quyền xem các phòng trong nhà trọ này không?
        $this->authorize('viewAny', [Room::class, $house]);

        // Tải sẵn thông tin các phòng và người thuê trong từng phòng
        $house->load('rooms.users');

        return view('rooms.i3ndex', compact('house'));
    }

    public function create(BoardingHouse $house)
    {
        // ✅ KIỂM TRA QUYỀN: User có quyền tạo phòng cho nhà trọ này không?
        $this->authorize('create', [Room::class, $house]);

        $users = User::where('role', 'user')->orderBy('username')->get();
        
        // Lấy danh sách ID người thuê đã có phòng trong nhà trọ này để loại trừ
        $tenantIdsInHouse = $house->tenants()->pluck('users.id');
        $availableUsers = $users->whereNotIn('id', $tenantIdsInHouse);

        // Sửa dòng cuối cùng của hàm create
return view('rooms.create', ['house' => $house, 'users' => $availableUsers]);
    }

    public function store(Request $request, BoardingHouse $house)
{
    // ✅ KIỂM TRA QUYỀN
    $this->authorize('create', [Room::class, $house]);

    $data = $request->validate([
        'name' => 'required|string|max:50',
        'area' => 'required|numeric|min:5',
        'price' => 'required|numeric|min:0',
        'capacity' => 'required|integer|min:1|max:20',
        'status' => 'required|boolean',
        'user_ids' => 'nullable|array',
        'user_ids.*' => 'exists:users,id',
    ]);

    // ✅ THÊM ID CỦA NGƯỜI TẠO PHÒNG
    $data['creator_id'] = Auth::id();

    DB::transaction(function () use ($house, $data) {
        // Tạo phòng với dữ liệu đã bao gồm creator_id
        $room = $house->rooms()->create($data);

        // Gán người thuê vào phòng (nếu có)
        if (!empty($data['user_ids'])) {
            $room->users()->sync($data['user_ids']);
        }
    });

    return redirect()
        // Sửa lỗi chính tả 'i3ndex' thành 'index'
        ->route('rooms.index', $house->id)
        ->with('success', 'Đã thêm phòng và gán cư dân!');
}

    public function edit(BoardingHouse $house, Room $room)
    {
        // ✅ KIỂM TRA QUYỀN
        $this->authorize('update', $room);
        
        $users = User::where('role', 'user')->orderBy('username')->get();
        
        // Lấy danh sách người thuê đã có phòng trong nhà trọ này (trừ những người đang ở phòng hiện tại)
        $otherTenantIds = $house->tenants()->where('rooms.id', '!=', $room->id)->pluck('users.id');
        $availableUsers = $users->whereNotIn('id', $otherTenantIds);

        return view('rooms.edit', compact('house', 'room', 'availableUsers'));
    }

    public function update(Request $request, BoardingHouse $house, Room $room)
    {
        // ✅ KIỂM TRA QUYỀN
        $this->authorize('update', $room);

        $data = $request->validate([
            'name' => 'required|string|max:50',
            'area' => 'required|numeric|min:5',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'required|boolean',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        DB::transaction(function () use ($room, $data) {
            $room->update($data);
            $room->users()->sync($data['user_ids'] ?? []);
        });

        return redirect()
            ->route('rooms.i3ndex', $house->id) // Chuyển hướng về trang danh sách phòng
            ->with('success', 'Đã cập nhật phòng & cư dân!');
    }

    public function destroy(BoardingHouse $house, Room $room)
    {
        // ✅ KIỂM TRA QUYỀN
        $this->authorize('delete', $room);

        $room->delete();

        return redirect()
            ->route('rooms.i3ndex', $house->id) // Chuyển hướng về trang danh sách phòng
            ->with('success', 'Đã xoá phòng!');
    }

    public function bills(BoardingHouse $house, Room $room)
    {
        // ✅ KIỂM TRA QUYỀN
        $this->authorize('update', $room);
        
        $bills = $room->bills()->latest()->get();

        return view('rooms.bills', compact('house', 'room', 'bills'));
    }
}