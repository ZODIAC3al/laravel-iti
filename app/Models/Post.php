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
    'image',
];
    // Accessor to maintain backward compatibility
    public function getContentAttribute(): string
    {
        return $this->body ?? '';
    }

    function user(){
        return $this->belongsTo(User::class);
    }
    function posts(){
        return $this->hasMany(Post::class);
    }


}
