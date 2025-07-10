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



Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Trang chủ user
Route::get('/', [PostController::class, 'index'])->name('user.home');

// Đăng bài (chỉ khi login)
Route::middleware('auth')->post('/rooms', [RoomController::class, 'store'])->name('rooms.store');

// Dashboard admin
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/author/{id}', [AuthorController::class, 'show'])->name('author.posts');
Route::middleware(['auth'])->group(function () {
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::delete('/favorites/{post}', [FavoriteController::class, 'destroy'])->name('favorites.remove');
});
Route::middleware(['auth'])->group(function () {
    Route::post('/favorite-posts/{post}/toggle', [FavoritePostController::class, 'toggle'])->name('favorite-posts.toggle');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');
});

Route::get('/dashboard/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/dashboard/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::get('/dashboard/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/dashboard/posts/{post}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/dashboard/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::middleware('auth')->group(function () {
    // Danh sách – form – lưu
    Route::get ('/boarding-houses',          [BoardingHouseController::class,'index'])->name('boarding-houses.index');
    Route::get ('/boarding-houses/create',   [BoardingHouseController::class,'create'])->name('boarding-houses.create');
    Route::post('/boarding-houses',          [BoardingHouseController::class,'store'])->name('boarding-houses.store');

    // Sửa & xoá
    Route::get   ('/boarding-houses/{house}/edit',   [BoardingHouseController::class,'edit'])->name('boarding-houses.edit');
    Route::put   ('/boarding-houses/{house}',        [BoardingHouseController::class,'update'])->name('boarding-houses.update');
    Route::delete('/boarding-houses/{house}',        [BoardingHouseController::class,'destroy'])->name('boarding-houses.destroy');

    // 👉 Thêm phòng cho một nhà trọ
    Route::get ('/boarding-houses/{house}/rooms/create', [RoomController::class,'create'])->name('rooms.create');
    Route::post('/boarding-houses/{house}/rooms',        [RoomController::class,'store'])->name('rooms.store');
});

Route::middleware('auth')->group(function () {

    /* ---------- Boarding-house CRUD ---------- */
    Route::resource('boarding-houses', BoardingHouseController::class)
         ->except(['show'])               // nếu chưa cần show
         ->parameters(['boarding-houses' => 'house']);   // dùng {house}

    /* ---------- Thêm phòng cho 1 nhà trọ ---------- */
    // Form thêm phòng
    Route::get( 'boarding-houses/{house}/rooms/create',
        [RoomController::class, 'create'])
        ->name('rooms.create');

    // Lưu phòng
    Route::post('boarding-houses/{house}/rooms',
        [RoomController::class, 'store'])
        ->name('rooms.store');
});



// routes/web.php
Route::get('/houses/{house}/rooms', [RoomController::class,'index'])
      ->name('rooms.index');

Route::middleware('auth')->group(function () {

    Route::get('/houses/{house}/rooms/create',     // GET
        [RoomController::class, 'create']
    )->name('rooms.create');

    Route::post('/houses/{house}/rooms',           // POST
        [RoomController::class, 'store']
    )->name('rooms.store');

    Route::get('/houses/{house}/rooms/{room}/edit',// GET
        [RoomController::class, 'edit']
    )->name('rooms.edit');

    Route::put('/houses/{house}/rooms/{room}',     // PUT/PATCH
        [RoomController::class, 'update']
    )->name('rooms.update');

    Route::delete('/houses/{house}/rooms/{room}',  // DELETE
        [RoomController::class, 'destroy']
    )->name('rooms.destroy');

    Route::get('/houses/{house}/rooms/{room}/payments',// GET
        [RoomController::class, 'payments']
    )->name('rooms.payments');
});


    Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
    Route::get('/tenants/{id}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
    Route::put('/tenants/{id}', [TenantController::class, 'update'])->name('tenants.update');


Route::resource('bills', BillController::class);

Route::middleware(['auth'])->group(function () {
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');         // Hiển thị báo cáo
        Route::get('/export', [ReportController::class, 'export'])->name('export'); // Xuất Excel
    });
});