<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Walk extends Model
{
    protected $table = 'walks';
    public $timestamps = false;

    protected $fillable = ['subcell_id','lead','slot','grouplink','status'];

    public function subcell()
    {
        return $this->belongsTo(Subcell::class, 'subcell_id', 'id');
    }
}
