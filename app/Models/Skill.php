<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'type',
        'skill_name',
        'short_description',
        'project_link',
        'is_active',
        'user_id',
        'percentage',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
