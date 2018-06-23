<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class caravane_itineraire extends Model
{
    //
    public function caravane()
    {
        return $this->belongsTo(Caravane::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }
}
