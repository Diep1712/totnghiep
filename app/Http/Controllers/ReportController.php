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
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Facade;


class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
    
        if ($user->role !== 'admin' && $user->role !== 'landlord') {
            abort(403, 'Bạn không có quyền truy cập vào trang này.');
        }
    
        $month = $request->input('month');
        $year = $request->input('year');
    
        // --- Bắt đầu lọc truy vấn theo vai trò người dùng ---
        $boardingHouseQuery = BoardingHouse::query();
        $roomQuery = Room::query();
        $billQuery = Bill::query(); // Query gốc cho hóa đơn
        $contractQuery = Contract::query();
        $tenantQuery = User::whereHas('rooms');
    
        if ($user->role === 'landlord') {
            $houseIds = BoardingHouse::where('user_id', $user->id)->pluck('id');
            $roomIds = Room::whereIn('boarding_house_id', $houseIds)->pluck('id');

            // Áp dụng bộ lọc cho các query
            $boardingHouseQuery->whereIn('id', $houseIds);
            $roomQuery->whereIn('id', $roomIds);
            $billQuery->whereIn('room_id', $roomIds);
            $contractQuery->whereIn('room_id', $roomIds);
            $tenantQuery->whereHas('rooms', fn($q) => $q->whereIn('rooms.id', $roomIds));
        }
    
        // --- Tính toán các chỉ số tổng quan ---
        $totalHouses = $boardingHouseQuery->count();
        $totalRooms = $roomQuery->clone()->count(); // Clone để không ảnh hưởng đến các pluck('id') sau
        
        // Lấy ID các phòng của landlord để tính toán chính xác hơn
        $landlordRoomIds = $roomQuery->pluck('id');
        $rentedRoomIds = RoomUser::whereIn('room_id', $landlordRoomIds)->where('status', 1)->pluck('room_id')->unique();
        $rentedRooms = $rentedRoomIds->count();
        $vacantRooms = $totalRooms - $rentedRooms;
        
        $totalTenants = User::whereHas('rooms', fn($q) => $q->whereIn('rooms.id', $rentedRoomIds))->distinct()->count('users.id');
    
        $activeContracts = $contractQuery->where('status', 1)->where('end_date', '>=', now())->count();
    
        // --- TÍNH TOÁN DOANH THU (ĐÃ SỬA) ---
        // Clone query hóa đơn đã được lọc theo vai trò (landlord/admin)
        $revenueQuery = $billQuery->clone() 
            ->selectRaw('MONTH(payment_date) as month, SUM(room_rent + water_price * water_usage + electricity_price * electricity_usage + other_price + fine_amount) as total')
            // ✅ ĐIỀU KIỆN QUAN TRỌNG: Chỉ tính các hóa đơn có status = 1 (đã thanh toán)
            ->where('status', 1) 
            // Thêm điều kiện payment_date không rỗng để chắc chắn hơn
            ->whereNotNull('payment_date') 
            ->groupBy(DB::raw('MONTH(payment_date)'));
    
        // Áp dụng bộ lọc thời gian nếu có
        if ($month) {
            $revenueQuery->whereMonth('payment_date', $month);
        }
        if ($year) {
            $revenueQuery->whereYear('payment_date', $year);
        }
        
        $monthlyRevenue = $revenueQuery->get();
    
        // --- Tính tổng tiền CHƯA thanh toán ---
        $unpaidTotal = $billQuery->clone()
            // Lấy các hóa đơn chưa thanh toán (status != 1 hoặc status = 0)
            ->where('status', '!=', 1) 
            ->sum(DB::raw('room_rent + water_price * water_usage + electricity_price * electricity_usage + other_price + fine_amount'));
        
        return view('reports.index', compact(
            'totalTenants', 'totalRooms', 'rentedRooms', 'vacantRooms', 
            'totalHouses', 'activeContracts', 'monthlyRevenue', 'unpaidTotal'
        ));
    }

    public function export(Request $request)
    {
        $month = $request->query('month');
        $year = $request->query('year');

        return Excel::download(new ReportExport(auth()->user(), $month, $year), 'bao_cao_doanh_thu.xlsx');
    }
}
