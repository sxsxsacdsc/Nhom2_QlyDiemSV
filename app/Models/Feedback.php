<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    public const CATEGORIES = [
        'score' => 'Điểm số',
        'profile' => 'Hồ sơ cá nhân',
        'class' => 'Lớp học',
        'other' => 'Vấn đề khác',
    ];

    public const STATUSES = [
        'pending' => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'resolved' => 'Đã giải quyết',
    ];

    protected $table = 'feedbacks';

    protected $fillable = [
        'student_id', 'category', 'title', 'content',
        'status', 'reply', 'replied_by', 'replied_at',
    ];

    protected $casts = ['replied_at' => 'datetime'];

    // Phản hồi đã được trả lời nhưng sinh viên chưa xem
    public function scopeUnreadReply($query)
    {
        return $query->whereNotNull('reply')->whereNull('reply_viewed_at');
    }

    public function hasUnreadReply(): bool
    {
        return $this->reply !== null && $this->reply_viewed_at === null;
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function replier()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }
}
