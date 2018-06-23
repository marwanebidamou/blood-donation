<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    //
    public function centre_fixe()
    {
        return $this->belongsTo(CentreFixe::class, 'id');
    }

    public function caravane_itineraire()
    {
        return $this->belongsTo(caravane_itineraire::class, 'id');
    }
}
