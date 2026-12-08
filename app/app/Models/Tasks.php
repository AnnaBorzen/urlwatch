<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Tasks extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'status',
        'total_urls',
        'done_urls',
        'user_id'
    ];

    protected $casts = [
        'status'     => TaskStatus::class,
        'total_urls' => 'integer',
        'done_urls'  => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

     public function urls(): HasMany
    {
        return $this->hasMany(TaskUrl::class);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [TaskStatus::Done, TaskStatus::Failed], true);
    }
}
