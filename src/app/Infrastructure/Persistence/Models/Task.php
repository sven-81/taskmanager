<?php

namespace App\Infrastructure\Persistence\Models;


use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'title', 'description'];

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
