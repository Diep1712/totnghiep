<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardingHouseController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FavoritePostController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\WebhookController;   
use App\Http\Controllers\PaymentController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Tệp này chứa tất cả các route cho ứng dụng của bạn.
| Các nhóm route được sắp xếp theo chức năng và quyền truy cập.
|
*/

// =========================================================================
// == CÁC ROUTE CÔNG KHAI (Không yêu cầu đăng nhập)
// =========================================================================

// --- Xác thực (Authentication) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// --- Hiển thị nội dung công khai ---
Route::get('/', [PostController::class, 'index'])->name('user.home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/author/{id}', [AuthorController::class, 'show'])->name('author.posts');


// =========================================================================
// == CÁC ROUTE YÊU CẦU ĐĂNG NHẬP (Authenticated)
// =========================================================================

Route::middleware('auth')->group(function () {

    // --- Đăng xuất ---
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // --- Admin Dashboard ---
    Route::get('/admin', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // --- Quản lý Bài đăng (Posts) ---
    // Ghi chú: Có một số route được định nghĩa trùng lặp.
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');

    Route::get('/dashboard/posts', [PostController::class, 'index3'])->name('posts.index');
    Route::get('/dashboard/posts/create', [PostController::class, 'create'])->name('posts.create'); // Trùng lặp
    Route::get('/dashboard/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/dashboard/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/dashboard/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // --- Quản lý Yêu thích (Favorites) ---
    // Ghi chú: Route toggle được định nghĩa 2 lần với URL khác nhau.
    Route::get('/favorites', [FavoritePostController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{post}/toggle', [FavoritePostController::class, 'toggle'])->name('favorite-posts.toggle');
    Route::delete('/favorites/{post}', [FavoritePostController::class, 'remove'])->name('favorites.remove');
    Route::post('/favorite-posts/{post}/toggle', [FavoritePostController::class, 'toggle'])->name('favorite-posts.toggle'); // Trùng lặp

    // --- Quản lý Nhà trọ và Phòng trọ (Boarding Houses & Rooms) ---
    // Ghi chú: Có nhiều cách định nghĩa route cho cùng một chức năng.
    
    // Các route được định nghĩa riêng lẻ
    Route::get('/boarding-houses', [BoardingHouseController::class,'index'])->name('boarding-houses.index');
    Route::get('/boarding-houses/create', [BoardingHouseController::class,'create'])->name('boarding-houses.create');
    Route::post('/boarding-houses', [BoardingHouseController::class,'store'])->name('boarding-houses.store');
    Route::get('/boarding-houses/{house}/edit', [BoardingHouseController::class,'edit'])->name('boarding-houses.edit');
    Route::put('/boarding-houses/{house}', [BoardingHouseController::class,'update'])->name('boarding-houses.update');
    Route::delete('/boarding-houses/{house}', [BoardingHouseController::class,'destroy'])->name('boarding-houses.destroy');
    
    // Thêm phòng cho một nhà trọ (theo định nghĩa riêng)
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store'); // Route chung, không có prefix nhà trọ
    Route::get('/boarding-houses/{house}/rooms/create', [RoomController::class,'create'])->name('rooms.create');
    Route::post('/boarding-houses/{house}/rooms', [RoomController::class,'store'])->name('rooms.store');

    // Các route được định nghĩa qua resource và lồng nhau
    Route::resource('boarding-houses', BoardingHouseController::class)
          ->except(['show'])
          ->parameters(['boarding-houses' => 'house']);
          
    Route::get('boarding-houses/{house}/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('boarding-houses/{house}/rooms', [RoomController::class, 'store'])->name('rooms.store');

    // Các route quản lý phòng trọ với prefix /houses
    Route::get('/houses/{house}/rooms', [RoomController::class,'index'])->name('rooms.index');
    Route::get('/houses/{house}/room', [RoomController::class,'i3ndex'])->name('rooms.i3ndex'); // Route với lỗi chính tả được giữ lại
    Route::get('/houses/{house}/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/houses/{house}/rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('/houses/{house}/rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/houses/{house}/rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/houses/{house}/rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
    Route::get('/houses/{house}/rooms/{room}/payments', [RoomController::class, 'payments'])->name('rooms.payments');

    // --- Quản lý Người thuê (Tenants) ---
    Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/{id}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/tenants/{id}', [TenantController::class, 'update'])->name('tenants.update');

    // --- Quản lý Hóa đơn (Bills) ---
    Route::post('/bills/{bill}/send-via-chat', [BillController::class, 'sendViaChat'])->name('bills.send_via_chat');
    Route::resource('bills', BillController::class)->names('bills');
    Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');


    // --- Báo cáo (Reports) ---
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export', [ReportController::class, 'export'])->name('export');
    });

    // --- Trò chuyện (Chat) ---
    // Route::get('/chat/{receiver_id}', [ChatController::class, 'index'])->name('chat.view');
    // Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
    // Route::get('/chat', function () {
    //     $user = auth()->user();
    //     $users = \App\Models\User::where('id', '!=', $user->id)
    //         ->withCount(['sentMessages as unread_count' => function ($query) use ($user) {
    //             $query->where('receiver_id', $user->id)->where('is_read', false);
    //         }])
    //         ->orderByDesc('unread_count')
    //         ->get();
    //     return view('messages.chat', [
    //         'receiver' => null,
    //         'messages' => [],
    //         'users' => $users
    //     ]);
    // })->name('chat.index');
});




Route::middleware('auth')->group(function () {
    // Route để xem chi tiết hóa đơn (đây là nơi đặt nút "Thanh toán")
    Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
    
    // Route để hiển thị trang QR Code
    Route::get('/bills/{bill}/pay', [PaymentController::class, 'showQrPage'])->name('bills.pay');
    
    // Route để Javascript kiểm tra trạng thái hóa đơn (API)
    Route::get('/bills/{bill}/check', [PaymentController::class, 'getBillStatus'])->name('bills.check');
});

// Route cho Webhook từ SePay - Route này KHÔNG cần 'auth'
// URL này bạn sẽ cần phải cấu hình trong tài khoản SePay của bạn
Route::post('/webhooks/sepay', [PaymentController::class, 'handleSepayWebhook'])->name('webhooks.sepay');


Route::middleware(['auth'])->group(function () {

    // 1. Route để hiển thị giao diện chat
    // {receiverId?} nghĩa là tham số receiverId là không bắt buộc.
    // - Admin có thể vào /chat (xem danh sách) hoặc /chat/12 (chat với user 12).
    // - Client khi vào /chat sẽ được controller tự động xử lý để chat với admin.
    Route::get('/chat/{receiverId?}', [ChatController::class, 'index'])->name('chat.index');

    // 2. API Route để gửi tin nhắn
    // JavaScript sẽ gọi đến route này để gửi tin nhắn đi.
    Route::post('/chat/send', [ChatController::class, 'sendMessageApi'])->name('chat.send.api');

    // 3. API Route để lấy danh sách tin nhắn
    // JavaScript sẽ gọi đến route này mỗi vài giây để cập nhật tin nhắn mới.
    Route::get('/chat/messages/{receiverId}', [ChatController::class, 'getMessagesApi'])->name('chat.messages.api');
    
});