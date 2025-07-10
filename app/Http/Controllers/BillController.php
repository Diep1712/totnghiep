<?php

// app/Http/Controllers/BillController.php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index()
    {
        $bills = Bill::with(['room', 'payer'])->latest()->get();
        return view('bills.index', compact('bills'));
    }

   public function create()
    {
        $rooms = Room::all();
        $users = User::all();
        return view('bills.create', compact('rooms', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'payer_id' => 'nullable|exists:users,id',
            'due_date' => 'required|date',
            'room_rent' => 'required|numeric',
            'electricity_usage' => 'required|numeric',
            'electricity_price' => 'required|numeric',
            'water_usage' => 'required|numeric',
            'water_price' => 'required|numeric',
            'fine_amount' => 'nullable|numeric',
            'other_price' => 'nullable|numeric',
            'status' => 'boolean'
        ]);

        Bill::create($data);

        return redirect()->route('bills.index')->with('success', 'Tạo hóa đơn thành công!');
    }

    public function edit(Bill $bill)
    {
        $rooms = Room::all();
        $users = User::all();
        return view('bills.edit', compact('bill', 'rooms', 'users'));
    }

    public function update(Request $request, Bill $bill)
    {
        $data = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'payer_id' => 'nullable|exists:users,id',
            'due_date' => 'required|date',
            'room_rent' => 'required|numeric',
            'electricity_usage' => 'required|numeric',
            'electricity_price' => 'required|numeric',
            'water_usage' => 'required|numeric',
            'water_price' => 'required|numeric',
            'fine_amount' => 'nullable|numeric',
            'other_price' => 'nullable|numeric',
            'status' => 'boolean'
        ]);

        $bill->update($data);

        return redirect()->route('bills.index')->with('success', 'Cập nhật hóa đơn thành công!');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Xóa hóa đơn thành công!');
    }
}

