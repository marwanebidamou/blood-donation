<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Centre extends Model
{
    //
    public function centreFixe()
    {
        return $this->hasOne(CentreFixe::class,'id');
    }

    public function caravane()
    {
        return $this->hasOne(Caravane::class,'id');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class,'employee_centers','center_id','employee_id');
    }
}
