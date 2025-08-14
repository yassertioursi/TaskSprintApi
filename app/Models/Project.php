<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'end_timestamp',
        'user_id',
    ];

    protected $appends = ['progress'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function getProgressAttribute()
    {
        $totalTasks = $this->tasks()->count();

        if ($totalTasks === 0) {
            return 0;
        }

        $doneTasks = $this->tasks()->where('status', 'done')->count();

        return round($doneTasks / $totalTasks, 2);
    }
}
