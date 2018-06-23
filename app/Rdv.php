<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rdv extends Model
{
    //
    protected $table = 'rdv';

    public function donneur()
    {
        return $this->hasOne(Donneur::class,'id','donneur_id');
    }

    public function centre()
    {
        return $this->hasOne(Centre::class,'id','centre_id');
    }

    public function itineraire()
    {
        return $this->hasOne(caravane_itineraire::class,'id','itineraire_id');
    }

    public function get_centre(){
        if (!$this->itineraire_id)
            return $this->centre->libelle;
        else
            return $this->centre->libelle."\r\n".$this->itineraire->location->libelle;

    }

    public function get_statut(){
        if ($this->statut){
            return $this->statut;
        }
        else{
            return 'En attente';
        }
    }
}
