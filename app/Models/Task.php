<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'project_id',
        'assignee_id',
        'author_id',
    ];

    protected $attributes = [
        'status' => TaskStatus::DRAFT->value,
    ];

    protected function casts()
    {
        return [
            'status' => TaskStatus::class,
        ];
    }

    public function scopeAssignedOnly($query, $text, User $user)
    {
        if (! $text) {
            return $query;
        }

        return $query->where('assignee_id', $user->id);
    }

    public function scopeStatus($query, $text)
    {
        if (! $text) {
            return $query;
        }

        return $query->where('status', $text);
    }

    public function author()
    {
        return $this->belongsTo(User::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
