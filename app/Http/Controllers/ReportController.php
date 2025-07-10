<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Room;
use App\Models\RoomUser;
use App\Models\BoardingHouse;
use App\Models\Contract;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        // Tổng số người thuê
        $totalTenants = User::whereHas('rooms', function($q) {
            $q->where('room_users.status', 1);
        })->count();

        // Tổng số phòng
        $totalRooms = Room::count();

        // Phòng đã thuê
        $rentedRooms = RoomUser::where('status', 1)->distinct('room_id')->count('room_id');

        // Phòng trống
        $vacantRooms = $totalRooms - $rentedRooms;

        // Số nhà trọ
        $totalHouses = BoardingHouse::count();

        // Hợp đồng còn hiệu lực
        $activeContracts = Contract::where('status', 1)
            ->where('end_date', '>=', now())
            ->count();

        // Doanh thu theo tháng
        $billsQuery = Bill::query()
            ->selectRaw('MONTH(payment_date) as month, SUM(room_rent + water_price * water_usage + electricity_price * electricity_usage + other_price + fine_amount) as total')
            ->whereNotNull('payment_date')
            ->where('status', 1)
            ->groupBy(DB::raw('MONTH(payment_date)'));

        if ($month) {
            $billsQuery->whereMonth('payment_date', $month);
        }

        if ($year) {
            $billsQuery->whereYear('payment_date', $year);
        }

        $monthlyRevenue = $billsQuery->get();

        // Tổng tiền chưa thanh toán
        $unpaidTotal = Bill::whereNull('payment_date')
            ->where('status', '!=', 1)
            ->sum(DB::raw('room_rent + water_price * water_usage + electricity_price * electricity_usage + other_price + fine_amount'));

        return view('reports.index', [
            'totalTenants' => $totalTenants,
            'totalRooms' => $totalRooms,
            'rentedRooms' => $rentedRooms,
            'vacantRooms' => $vacantRooms,
            'totalHouses' => $totalHouses,
            'activeContracts' => $activeContracts,
            'monthlyRevenue' => $monthlyRevenue,
            'unpaidTotal' => $unpaidTotal
        ]);
    }
}
