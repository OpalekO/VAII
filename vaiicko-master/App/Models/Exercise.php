<?php

namespace App\Models;

use Framework\Core\Model;

class Exercise extends Model
{
    protected static ?string $tableName = 'exercises';

    protected static ?array $fillable = [
        'workoutId',
        'name',
        'setCount',
        'reps',
        'weight'
    ];

    public ?int $id = null;
    public ?int $workoutId = null;
    public ?string $name = null;
    public ?int $setCount = null;
    public ?int $reps = null;
    public ?float $weight = null;
}
