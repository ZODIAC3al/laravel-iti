<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Post extends Model
{
    use HasFactory, SoftDeletes;

    // Allow these fields to be mass-assigned
    protected $fillable = [
        'title',
        'body',
        'author',
        'user_id',
    ];

    // Accessor to maintain backward compatibility
    public function getContentAttribute(): string
    {
        return $this->body ?? '';
    }

    // Relationship: Post belongs to User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}