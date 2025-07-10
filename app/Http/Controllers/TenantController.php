<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Room;
use Illuminate\Http\Request;

class TenantController extends Controller
{
   public function index()
{
    $tenants = User::where('role', '!=', 'admin') // loại admin
        ->with([
            'rooms.boardingHouse',
            'contract'
        ])
        ->get();

    return view('tenants.index', compact('tenants'));
}


    public function edit($id)
    {
        $tenant = User::with('rooms')->findOrFail($id);
        $rooms = Room::where('status', 1)->get(); // chỉ lấy phòng đang hoạt động
        return view('tenants.edit', compact('tenant', 'rooms'));
    }

    public function update(Request $request, User $tenant)
{
    $request->validate([
        'username' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'cccd' => 'nullable|string|max:20',
        'room_id' => 'required|exists:rooms,id',
        'contract_file' => 'nullable|file|mimes:pdf|max:5120', // max 5MB
    ]);

    // Cập nhật thông tin người thuê
    $tenant->update($request->only('username', 'phone', 'cccd'));

    // Gán phòng
    $tenant->rooms()->sync([$request->room_id]);

    // Xử lý file hợp đồng
    if ($request->hasFile('contract_file')) {
        $filePath = $request->file('contract_file')->store('contracts', 'public');

        if ($tenant->contract) {
            // Cập nhật file mới
            $tenant->contract->update(['file_path' => $filePath]);
        } else {
            // Tạo mới nếu chưa có
            $tenant->contract()->create([
                'file_path' => $filePath,
                'room_id' => $request->room_id,
            ]);
        }
    }

    return redirect()->route('tenants.index')->with('success', 'Cập nhật thành công!');
}

}
