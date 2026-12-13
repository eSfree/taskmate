<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'course_name',
        'description',
        'assigned_date',
        'deadline',
        'priority',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'deadline' => 'date',
        ];
    }

    public function getReminderAttribute(): string
    {
        if ($this->status === 'Selesai') {
            return 'Selesai';
        }

        $days = (int) now()->startOfDay()->diffInDays($this->deadline->copy()->startOfDay(), false);

        return match (true) {
            $days < 0 => 'Terlambat',
            $days === 0 => 'Deadline hari ini',
            $days === 1 => 'Deadline besok',
            $days === 2 => 'Segera dikumpulkan',
            default => 'Tugas mendatang',
        };
    }

    public function getReminderClassAttribute(): string
    {
        return match ($this->reminder) {
            'Selesai' => 'green',
            'Terlambat' => 'red',
            'Deadline hari ini', 'Deadline besok', 'Segera dikumpulkan' => 'orange',
            default => 'blue',
        };
    }
}
