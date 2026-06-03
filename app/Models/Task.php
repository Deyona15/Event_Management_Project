<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['task_name', 'assigned_to', 'event_id', 'status'];

    // This allows $task->event to work
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
