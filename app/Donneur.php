<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Donneur extends Model
{
    //

    public function rdvs()
    {
        return $this->hasMany(Rdv::class);
    }

    public function user()
    {
        return $this->hasOne(User::class,'id');
    }

}
