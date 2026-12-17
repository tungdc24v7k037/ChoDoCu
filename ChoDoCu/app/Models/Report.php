<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'listing_id',
        'user_id',
        'reason',
        'description',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_note',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public const REASONS = [
        'scam' => 'Có dấu hiệu lừa đảo',
        'false_info' => 'Thông tin không chính xác',
        'prohibited' => 'Sản phẩm bị cấm',
        'fake' => 'Hàng giả, hàng nhái',
        'spam' => 'Tin đăng spam hoặc trùng lặp',
        'sold' => 'Sản phẩm đã bán',
        'other' => 'Lý do khác',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class)
            ->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }
}