<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    protected $fillable = [
        'author_first_name',
        'author_last_name',
        'author_email',
        'author_phone',
        'title',
        'category',
        'description',
        'publication_date',
        'cover_image',
    ];
    use HasFactory;
}
