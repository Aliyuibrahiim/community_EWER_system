<?php

namespace App\Models;

use App\Enums\UserRole; 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    protected function casts(): array
    {
        return [
            'slug' => UserRole::class,
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}