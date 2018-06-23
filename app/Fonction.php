<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{

    public function employees()
    {
        return $this->hasMany('App\Employee');
    }
}
