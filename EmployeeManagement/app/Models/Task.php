<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'assigned_to',
        'assigned_by',
        'title',
        'description',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date:Y-m-d',
        ];
    }

    public function assignedTo()
{
    return $this->belongsTo(User::class, 'assigned_to');
}

public function assignedBy()
{
    return $this->belongsTo(User::class, 'assigned_by');
}
}
