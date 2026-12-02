<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $table = 'follow_ups';

    protected $fillable = ['person', 'when_at', 'reason', 'done'];

    protected $casts = ['when_at' => 'datetime', 'done' => 'boolean'];
}
