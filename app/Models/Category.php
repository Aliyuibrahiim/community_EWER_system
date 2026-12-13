<?php

namespace App\Models;

use App\Enums\UrgencyLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'suggested_urgency', 'description', 'is_active'];

    protected function casts(): array
    {
        return [
            'suggested_urgency' => UrgencyLevel::class,
            'is_active' => 'boolean',
        ];
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}