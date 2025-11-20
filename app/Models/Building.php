<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $guarded = [
        'id',
    ];

    public function organizations()
{
    return $this->hasMany(Organization::class);
}
}
