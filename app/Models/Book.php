<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'author', // NEW: Added this field
       
        'publish_date', // NEW: Added this field
         // IMPORTANT: We need to link the book to the current user
        
    ];

    /**
     * Get the user that owns the Book.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
