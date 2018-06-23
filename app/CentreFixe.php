<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CentreFixe extends Model
{
    //
    /**
     * Get the post that owns the comment.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }
}
