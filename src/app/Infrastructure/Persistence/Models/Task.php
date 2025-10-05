<?php

namespace App\Infrastructure\Persistence\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** @codeCoverageIgnore */
class Task extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['title', 'description', 'status'];

    protected $casts = ['id' => 'integer',];


    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
