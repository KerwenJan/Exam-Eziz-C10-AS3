<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Electronic extends Model
{
    public function phones()
    {
        return $this->hasMany(Phone::class, 'electronic_id');
    }
}
