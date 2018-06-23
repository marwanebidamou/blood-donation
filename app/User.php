<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    /*

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */

    /*protected $fillable = [
        'nom','prenom', 'email', 'password','tel','date_naissance','photo','sexe',
    ];*/

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function donneur()
    {
        return $this->hasOne('App\Donneur','id');
    }

    public function employee()
    {
        return $this->hasOne('App\Employee','id');
    }
    public function fonction()
    {
        return $this->employee->fonction->libelle;
    }

    public function is_employee(){
        if ($this!=null)
            return $this->employee!=null;
        else
            return false;
    }

    public function full_name(){
        return $this->nom.' '.$this->prenom;
    }

    /**
     * @return mixed
     */
    public function getPhotoAttribute($value)
    {
        $href ="";
        if ( $value!==null) {
            $href = asset('storage/'.$value);
         }
         else if ($this->attributes['sexe']=='M'){
             $href = asset('storage/images/static/male_avatar.png');
         }
         else if ($this->attributes['sexe']=='F'){
             $href = asset('storage/images/static/female_avatar.png');
         }

        return $href;
    }

}
