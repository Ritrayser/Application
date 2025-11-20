<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $guarded = [
        'id',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function phones()
    {
        return $this->hasMany(Phone::class);
    }

    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'organization_activity', 'organization_id', 'activity_id');
    }
}
