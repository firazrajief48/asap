<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlaRule extends Model
{
    protected $fillable = ['name', 'priority_level', 'response_time_minutes', 'escalation_after_minutes', 'target_role_slug', 'is_active'];
    protected function casts(): array { return ['response_time_minutes' => 'integer', 'escalation_after_minutes' => 'integer', 'is_active' => 'boolean']; }
}