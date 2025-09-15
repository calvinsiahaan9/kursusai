<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Tambahkan ini biar bisa mass assignment
    protected $fillable = [
        'title',
        'content',
    ];
}
