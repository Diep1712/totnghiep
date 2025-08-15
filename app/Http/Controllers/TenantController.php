<?php

// FILE: app/Http/Controllers/TenantController.php
// GHI CHÚ: Không có thay đổi trong file này, giữ nguyên để tham khảo.

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    use AuthorizesRequests;

    /**
     * Hiển thị danh sách người thuê thuộc quyền quản lý của chủ trọ.
     */
    public function index()
    {
        $landlord = Auth::user();

        // Lấy ID tất cả các nhà trọ mà chủ trọ này sở hữu
        $landlordHouseIds = $landlord->boardingHouses()->pluck('id');

        // Lấy danh sách người thuê (users) đang ở trong các phòng thuộc các nhà trọ đó
        $tenants = User::whereHas('rooms', function ($query) use ($landlordHouseIds) {
            $query->whereIn('boarding_house_id', $landlordHouseIds);
        })->with(['rooms.boardingHouse', 'contract'])->get();

        return view('tenants.index', compact('tenants'));
    }

    /**
     * Hiển thị form để sửa thông tin người thuê.
     */
    public function edit(User $tenant)
    {
        // ✅ KIỂM TRA QUYỀN: Dòng này sẽ gọi đến TenantPolicy
        $this->authorize('update', $tenant);

        $landlord = Auth::user();

        // Lấy danh sách các phòng CÒN TRỐNG của chủ trọ
        $vacantRooms = Room::whereIn('boarding_house_id', $landlord->boardingHouses()->pluck('id'))
                            ->where('status', 1) // status = 1 là còn trống
                            ->get();
        
        // Lấy phòng hiện tại của người thuê (nếu có)
        $currentRoom = $tenant->rooms()->first();

        // Gộp phòng hiện tại vào danh sách phòng có thể chọn (để không bị mất khi edit)
        if ($currentRoom) {
            $rooms = $vacantRooms->push($currentRoom)->unique('id');
        } else {
            $rooms = $vacantRooms;
        }

        return view('tenants.edit', compact('tenant', 'rooms'));
    }

    /**
     * Cập nhật thông tin người thuê trong cơ sở dữ liệu.
     */
    public function update(Request $request, User $tenant)
    {
        // ✅ KIỂM TRA QUYỀN: Dòng này sẽ gọi đến TenantPolicy
        $this->authorize('update', $tenant);

        $landlord = Auth::user();
        $landlordHouseIds = $landlord->boardingHouses()->pluck('id');

        $validatedData = $request->validate([
            'username' => 'required|string|max:255',
            'phone' => ['required', 'string', 'max:20', Rule::unique('users')->ignore($tenant->id)],
            'cccd' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($tenant->id)],
            // ✅ Validation nâng cao: phòng được chọn phải tồn tại VÀ thuộc sở hữu của chủ trọ
            'room_id' => [
                'required',
                Rule::exists('rooms', 'id')->whereIn('boarding_house_id', $landlordHouseIds),
            ],
            'contract_file' => 'nullable|file|mimes:pdf|max:5120', // max 5MB
        ]);

        DB::transaction(function () use ($request, $tenant, $validatedData) {
            // Cập nhật thông tin người thuê
            $tenant->update($request->only('username', 'phone', 'cccd'));

            // Gán phòng (sync sẽ tự động cập nhật bảng room_users)
            $tenant->rooms()->sync([$request->room_id]);

            // Xử lý file hợp đồng
            if ($request->hasFile('contract_file')) {
                $filePath = $request->file('contract_file')->store('contracts', 'public');

                // Sử dụng updateOrCreate để vừa cập nhật vừa tạo mới nếu chưa có
                $tenant->contract()->updateOrCreate(
                    ['user_id' => $tenant->id],
                    [
                        'contract_file' => $filePath,
                        'room_id' => $request->room_id,
                        'start_date' => now(), // Cần có ngày bắt đầu
                    ]
                );
            }
        });

        return redirect()->route('tenants.index')->with('success', 'Cập nhật thông tin người thuê thành công!');
    }
}