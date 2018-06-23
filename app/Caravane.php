<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Caravane extends Model
{
    //
    public function itineraires()
    {
        return $this->hasMany(caravane_itineraire::class);
    }
}
