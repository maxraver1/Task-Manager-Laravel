<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'is_important',
        'is_urgent',
        'due_at',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'is_completed' => 'boolean',
            'is_important' => 'boolean',
            'is_urgent' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the Eisenhower Matrix quadrant for this task
     * Returns array with quadrant name, label, and color
     */
    public function getPriorityQuadrant(): array
    {
        if ($this->is_urgent && $this->is_important) {
            return [
                'name' => 'urgent_important',
                'label' => 'Do First',
                'color' => 'electric-lime',
                'icon' => '🔥',
                'description' => 'Urgent & Important'
            ];
        }

        if (!$this->is_urgent && $this->is_important) {
            return [
                'name' => 'not_urgent_important',
                'label' => 'Schedule',
                'color' => 'blue',
                'icon' => '📅',
                'description' => 'Important & Not Urgent'
            ];
        }

        if ($this->is_urgent && !$this->is_important) {
            return [
                'name' => 'urgent_not_important',
                'label' => 'Delegate',
                'color' => 'amber',
                'icon' => '⚡',
                'description' => 'Urgent & Not Important'
            ];
        }

        return [
            'name' => 'not_urgent_not_important',
            'label' => 'Eliminate',
            'color' => 'gray',
            'icon' => '📋',
            'description' => 'Not Urgent & Not Important'
        ];
    }
}

