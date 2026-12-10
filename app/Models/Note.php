<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'meeting_number',
        'title',
        'key_points',
        'understanding_level',
        'has_task',
        'share_token'
    ];

    protected $casts = [
        'key_points' => 'array', // Otomatis ubah JSON database jadi Array PHP
        'has_task' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function task()
    {
        return $this->hasOne(Task::class);
    }
}
