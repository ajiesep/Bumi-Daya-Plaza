<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'priority',
        'deadline',
        'status'
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    // Relasi ke project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getPriorityLabelAttribute()
    {
        return match($this->priority) {
            1 => 'Low',
            2 => 'Medium',
            3 => 'High',
            default => 'Unknown'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            1 => 'Todo',
            2 => 'Doing',
            3 => 'Review',
            4 => 'Done',
            default => 'Unknown'
        };
    }

    public function getIsOverdueAttribute()
    {
        return $this->deadline < now() && $this->status != 4;
    }
}
