<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regency extends Model
{
    protected $fillable = ['code', 'name', 'type', 'province'];

    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
}