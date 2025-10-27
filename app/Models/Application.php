<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'date_start_at',
        'user_id',
        'payment',
    ];

    protected function casts(): array
    {
        return [
            'date_start_at' => 'datetime',
        ];
    }
}
