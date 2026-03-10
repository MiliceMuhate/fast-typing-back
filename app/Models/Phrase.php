<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phrase extends Model
{
    use HasFactory;

    protected $fillable = [
        'text',
        'language',
        'difficulty',
        'length',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
