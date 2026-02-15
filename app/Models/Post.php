<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // Champs autorisés à l'insertion
    protected $fillable = [
        'user_id',
        'content',
    ];

    // Relation : un post appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
