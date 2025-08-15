<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    use HasFactory;

    // Hằng số định nghĩa các trạng thái
    public const STATUS_UNPAID = 0;
    public const STATUS_PAID = 1;
    public const STATUS_PENDING = 2;
    public const STATUS_FAILED = -1;

    protected $guarded = [];

    // Tự động chuyển đổi kiểu dữ liệu
    protected $casts = [
        'due_date' => 'datetime',
        'payment_date' => 'datetime',
        'status' => 'integer',
        'room_rent' => 'float',
        'electricity_price' => 'float',
        'water_price' => 'float',
        'other_price' => 'float',
        'fine_amount' => 'float',
    ];

    /**
     * Thêm các thuộc tính ảo vào model khi chuyển thành JSON.
     * Cần 'status_name' để JavaScript ở trang thanh toán nhận diện.
     *
     * @var array
     */
    protected $appends = ['total_amount', 'status_name'];


    // =================================================================
    // THUỘC TÍNH ẢO (ACCESSORS)
    // =================================================================

    /**
     * Accessor tính tổng tiền.
     */
    public function getTotalAmountAttribute(): float
    {
        $electricityTotal = ($this->electricity_price ?? 0) * ($this->electricity_usage ?? 0);
        $waterTotal = ($this->water_price ?? 0) * ($this->water_usage ?? 0);
        $subtotal = ($this->room_rent ?? 0) + $electricityTotal + $waterTotal + ($this->other_price ?? 0);
        
        return $subtotal + ($this->fine_amount ?? 0);
    }

    /**
     * === QUAN TRỌNG: Accessor cho API & JavaScript ===
     * Trả về tên trạng thái bằng tiếng Anh để JavaScript so sánh.
     * Ví dụ: 'paid', 'pending'...
     */
    public function getStatusNameAttribute(): ?string
    {
        switch ((int) $this->status) {
            case self::STATUS_PAID:
                return 'paid';
            case self::STATUS_PENDING:
                return 'pending';
            case self::STATUS_FAILED:
                return 'failed';
            case self::STATUS_UNPAID:
            default:
                return 'unpaid';
        }
    }

    /**
     * === TÙY CHỌN: Accessor để hiển thị trên giao diện View ===
     * Trả về tên trạng thái bằng tiếng Việt để hiển thị cho người dùng.
     * Cách dùng trong file Blade: {{ $bill->status_text }}
     */
    public function getStatusTextAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_PAID => 'Đã thanh toán',
            self::STATUS_PENDING => 'Đang chờ xử lý',
            self::STATUS_FAILED => 'Thanh toán lỗi',
            default => 'Chưa thanh toán',
        };
    }

    // =================================================================
    // QUAN HỆ (RELATIONSHIPS)
    // =================================================================

    /**
     * Quan hệ: Hóa đơn này thuộc về một người thanh toán (User).
     */
    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payer_id');
    }

    /**
     * Quan hệ: Hóa đơn này thuộc về một phòng.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}