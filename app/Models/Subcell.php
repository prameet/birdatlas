<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subcell extends Model
{
    protected $table = 'subcells';
    public $timestamps = false;

    protected $fillable = [
        'cluster',
        'subcell',
        'cellname',
        'place',
        'startupcompleted'
    ];

    public function walks()
    {
        return $this->hasMany(Walk::class, 'subcell_id', 'id');
    }

    public function getCompletedAttribute()
    {
        return (int)$this->startupcompleted +
            $this->walks()->whereIn('status', ['COMPLETED', 'FORWARDED'])->count();
    }

    public function getComingUpAttribute()
    {
        return $this->walks()->where('status', 'PENDING')->count();
    }

    /**
     * Get the formatted display name for the subcell (subcell - cellname)
     */
    public function getDisplayNameAttribute()
    {
        return "{$this->subcell} – {$this->cellname}";
    }

    /**
     * Scope to sort by subcell number
     */
    public function scopeSortBySubcell($query)
    {
        return $query->orderByRaw('CAST(subcell AS UNSIGNED) ASC');
    }
}
