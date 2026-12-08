<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'priority',
        'due_date',
        'owner_id',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_members')->withPivot('role');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function getProgressPercentAttribute(): int
    {
        $total = $this->tasks->count();
        if ($total === 0) {
            return $this->status === 'completed' ? 100 : 0;
        }
        $done = $this->tasks->where('status', 'done')->count();
        return (int) round(($done / $total) * 100);
    }
}
