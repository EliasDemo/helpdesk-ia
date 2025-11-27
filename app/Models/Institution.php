<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo_path',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function intents()
    {
        return $this->hasMany(Intent::class);
    }
}
