<?php

namespace App\Models;

use App\Enums\TaskUrlStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskUrl extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'task_id',
        'url',
        'status',
        'http_status',
        'title',
        'size_bytes',
        'error',
        'fetched_at',
    ];

    protected $casts = [
        'status'     => TaskUrlStatus::class,
        'http_status' => 'integer',
        'size_bytes'  => 'integer',
        'fetched_at'  => 'datetime',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
