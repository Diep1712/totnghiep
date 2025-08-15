<?php

namespace App\Http\Controllers;

// Đảm bảo đã import Controller cơ sở
use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Room;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BillController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;
    /**
     * Hiển thị danh sách hóa đơn dựa trên vai trò người dùng.
     */
    public function index()
    {
        $user = Auth::user();
        // Bắt đầu truy vấn trên model Bill, tương đương "FROM bills"
        $query = Bill::with(['room.creator', 'payer']);
    
        // Kiểm tra vai trò của người dùng
        if ($user->role === 'landlord') {
            // ✅ Đoạn mã này tương đương với câu lệnh SQL của bạn
            // Nó lọc các hóa đơn (Bill) có mối quan hệ với phòng (room)...
            $query->whereHas('room', function ($roomQuery) use ($user) {
                // ...mà phòng đó phải có creator_id bằng id của người dùng đang đăng nhập.
                $roomQuery->where('creator_id', $user->id);
            });
        } elseif ($user->role === 'tenant') {
            $query->where('payer_id', $user->id);
        } elseif ($user->role === 'admin') {
            // Admin thấy tất cả
        } else {
            // Các vai trò khác không thấy gì
            $query->whereRaw('1 = 0');
        }
    
        // Sắp xếp theo ngày tạo mới nhất và thực thi truy vấn
        $bills = $query->latest()->get();
    
        // Trả về view với dữ liệu
        return view('bills.index', compact('bills'));
    }

    /**
     * Hiển thị form tạo hóa đơn mới.
     */
    public function create()
    {
        // 1. Ủy quyền cho hành động
        $this->authorize('create', Bill::class);
    
        // 2. Lấy tất cả các phòng do người dùng hiện tại tạo ra
        $rooms = Room::where('creator_id', Auth::id())->get();
    
        // 3. Lấy danh sách người thuê trong các phòng đó (Logic này vẫn đúng)
        // Lấy ID của các phòng mà chủ trọ này quản lý.
        $roomIds = $rooms->pluck('id');
    
        // Tìm tất cả người dùng (có vai trò 'user') đang thuê trong các phòng có ID ở trên.
        $users = User::where('role', 'user')
                       ->whereHas('rooms', function ($query) use ($roomIds) {
                           $query->whereIn('rooms.id', $roomIds);
                       })
                       ->get();
    
        // 4. Trả về view với dữ liệu đã được lọc chính xác
        // Đổi tên biến $users thành $tenants để rõ ràng hơn
        return view('bills.create', compact('rooms', 'users'));
    }

    /**
     * Hiển thị form chỉnh sửa hóa đơn.
     */
    public function edit(Bill $bill)
    {
       

        $rooms = Room::where('creator_id', Auth::id())->get();
        
        $users = User::all(); // Hoặc lọc danh sách người thuê nếu cần
        return view('bills.edit', compact('bill', 'rooms', 'users'));
    }
    
    /**
     * Lưu hóa đơn mới vào database.
     */
    public function store(Request $request)
    {
        // Thêm authorize ở đây để đảm bảo chỉ người có quyền mới được store
        $this->authorize('create', Bill::class);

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
    
        if ($request->input('status')) {
            $data['payment_date'] = now();
        }
    
        Bill::create($data);
    
        return redirect()->route('bills.index')->with('success', 'Tạo hóa đơn thành công!');
    }

    /**
     * Cập nhật hóa đơn trong database.
     */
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
    
        if ($request->input('status') && $bill->payment_date === null) {
            $data['payment_date'] = now();
        } elseif (!$request->input('status')) {
            $data['payment_date'] = null;
        }
    
        $bill->update($data);
    
        return redirect()->route('bills.index')->with('success', 'Cập nhật hóa đơn thành công!');
    }

    /**
     * Xóa hóa đơn.
     */
    public function destroy(Bill $bill)
    {
       
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Xóa hóa đơn thành công!');
    }

    /**
     * Gửi thông báo hóa đơn qua chat.
     */
    public function sendViaChat(Bill $bill)
    {
        

        $sender = auth()->user();
        $receiverId = $bill->payer_id;
    
        if (!$receiverId) {
            return back()->with('error', 'Không tìm thấy người nhận hóa đơn.');
        }
    
        // Tính toán và chuẩn bị thông tin
        $totalAmount = $bill->room_rent +
                       ($bill->electricity_price * $bill->electricity_usage) +
                       ($bill->water_price * $bill->water_usage) +
                       $bill->fine_amount +
                       $bill->other_price;
        
        // Luôn sử dụng file QR code cố định là 'bill_3.jpg'
        $qrFileName = 'bill_3.jpg';
        // Đường dẫn công khai tới file QR đã có sẵn trong storage/app/public/qrcodes
        $publicUrl = asset('storage/qrcodes/' . $qrFileName);
        $billDetailsUrl = route('bills.show', $bill->id);
    
        // Tạo nội dung tin nhắn
        $messageText = "📄 *Bạn nhận được một hóa đơn mới:*\n";
        $messageText .= "🔢 Mã hóa đơn: #{$bill->id}\n";
        $messageText .= "💰 Tổng tiền: " . number_format($totalAmount, 0, ',', '.') . " VNĐ\n";
        $messageText .= "🔗 Xem chi tiết: " . $billDetailsUrl . "\n\n";
        
        // ✅ SỬA LỖI: Thêm thuộc tính style để điều chỉnh kích thước ảnh.
        // Bạn có thể thay đổi giá trị '150px' thành kích thước mong muốn.
        $messageText .= "<img src='{$publicUrl}' alt='QR Code' style='width: 150px; height: auto;' />";
    
        // Lưu tin nhắn vào database
        Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiverId,
            'content' => $messageText,
        ]);
    
        return back()->with('success', 'Hóa đơn đã được gửi kèm mã QR qua tin nhắn.');
    }
    public function show(Bill $bill)
{
    // Tải sẵn các mối quan hệ để tránh lỗi N+1
    $bill->load(['room.creator', 'room.boardingHouse', 'payer']);

    // Trả về view với dữ liệu của hóa đơn
    return view('bills.show', compact('bill'));
}





/**
 * Trả về trạng thái của hóa đơn dưới dạng JSON để frontend kiểm tra.
 * Route: GET /bills/{bill}/status
 */
public function initiatePayment(Bill $bill)
    {
        // Kiểm tra quyền của người dùng
        if ($bill->payer_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Kiểm tra trạng thái hóa đơn
        if ($bill->status !== Bill::STATUS_UNPAID) {
            return back()->with('error', 'Hóa đơn này đã được thanh toán hoặc đang được xử lý.');
        }

        // Tính tổng số tiền
        $totalAmount = $bill->room_rent + ($bill->electricity_price * $bill->electricity_usage) + ($bill->water_price * $bill->water_usage) + $bill->other_price + $bill->fine_amount;

        // Cập nhật trạng thái hóa đơn thành "đang chờ"
        $bill->status = Bill::STATUS_PENDING;
        $bill->save();

        // Tạo link QR code
        $paymentMemo = "HD{$bill->id}";
        $qrCodeUrl = sprintf(
            "https://qr.sepay.vn/img?bank=%s&acc=%s&template=compact&amount=%d&des=%s",
            config('services.sepay.bank_code'),
            config('services.sepay.account_no'),
            (int) $totalAmount,
            $paymentMemo
        );
        
        // Trả về view để hiển thị mã QR
        return view('showQr', [ 
            'bill' => $bill,
            'qrCodeUrl' => $qrCodeUrl,
            'paymentMemo' => $paymentMemo,
            'totalAmount' => $totalAmount,
        ]);
    }

    /**
     * Trả về trạng thái của hóa đơn dưới dạng JSON để frontend kiểm tra.
     * Route: GET /bills/{bill}/status
     */
    public function getStatus(Bill $bill)
    {
        // Bảo mật: Đảm bảo người dùng chỉ được kiểm tra giao dịch của chính họ
        if ($bill->payer_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Trả về trạng thái hiện tại của hóa đơn
        return response()->json([
            'status' => $bill->status,
        ]);
    }
}