<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'user_id'];

    // Relasi: satu project punya banyak task
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // Relasi: project dibuat oleh user (admin)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

