<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // ini buat hitung jumlah task di projectnya
    public function getTaskCountAttribute()
    {
        return $this->tasks()->count();
    }

    // Rekap jumlah task berdasarkan status
    public function getTasksByStatusAttribute()
    {
        return [
            'todo' => $this->tasks()->where('status', 1)->count(),
            'doing' => $this->tasks()->where('status', 2)->count(),
            'review' => $this->tasks()->where('status', 3)->count(),
            'done' => $this->tasks()->where('status', 4)->count(),
        ];
    }

    // kalo ini persentase task yang done
    public function getProgressAttribute()
    {
        $totalTasks = $this->tasks()->count();
        if ($totalTasks == 0) return 0;
        
        $doneTasks = $this->tasks()->where('status', 4)->count();
        return round(($doneTasks / $totalTasks) * 100, 2);
    }

    // Cek project yg bermasalah
    public function getIsProblematicAttribute()
    {
        $hasOverdueTasks = $this->tasks()
            ->where('deadline', '<', now())
            ->where('status', '!=', 4)
            ->exists();
        
        $lowProgress = $this->progress < 50;
        
        return $hasOverdueTasks && $lowProgress;
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            1 => 'Planning',
            2 => 'On Progress',
            3 => 'Done',
            default => 'Unknown'
        };
    }
}
