<?php

declare(strict_types=1);

namespace App\Infrastructure\Todo\Models;

use Illuminate\Database\Eloquent\Model;

class TodoEloquentModel extends Model
{
    protected $table = 'todos';

    protected $fillable = [
        'title',
        'completed',
    ];

    protected $casts = [
        'completed' => 'boolean',
    ];
}
