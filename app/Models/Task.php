<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'assigned_to',
        'ai_summary',
        'ai_priority',
    ];

    protected $casts = [
        'priority' => \App\Enums\TaskPriority::class,
        'status' => \App\Enums\TaskStatus::class,
        'due_date' => 'date',
        'ai_priority' => \App\Enums\TaskPriority::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
