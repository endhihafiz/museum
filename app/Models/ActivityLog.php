<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'aksi',
        'subjek_type',
        'subjek_id',
        'deskripsi',
    ];

    protected $casts = [
        'user_id'   => 'integer',
        'subjek_id' => 'integer',
    ];

    // Relasi: ActivityLog -> User (pengguna yang melakukan aksi; bisa null)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
