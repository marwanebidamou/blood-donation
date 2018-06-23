<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Employee extends Model
{
    //
    protected $fillable = [
        'id','fonction_id',
        ];

    public function fonction()
    {
        return $this->belongsTo('App\Fonction','fonction_id')->withDefault();
    }

    public function centres()
    {
        return $this->belongsToMany(Centre::class,'employee_centers','employee_id','center_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class,'role_employee','employee_id','role_id');
    }
#region Roles
    /**
     * @param string|array $roles
     */
    public function authorizeRoles($roles)
    {
        if (is_array($roles)) {
            return $this->hasAnyRole($roles) ||
                abort(401, 'This action is unauthorized.');
        }
        return $this->hasRole($roles) ||
            abort(401, 'This action is unauthorized.');
    }
    /**
     * Check multiple roles
     * @param array $roles
     */
    public function hasAnyRole($roles)
    {
        return null !== $this->roles()->whereIn('name', $roles)->first();
    }
    /**
     * Check one role
     * @param string $role
     */
    public function hasRole($role)
    {
        return null !== $this->roles()->where('name', $role)->first();
    }
#endregion

    #region Droit Centres

    public function authorizeCentre($centres)
    {
        if (is_array($centres)) {
            return $this->hasAnyCentre($centres) ||
                abort(401, 'This action is unauthorized.');
        }
        return $this->hasCentre($centres) ||
            abort(401, 'This action is unauthorized.');
    }
    /**
     * Check multiple roles
     * @param array $roles
     */
    public function hasAnyCentre($centre)
    {
        return null !== $this->centres()->whereIn('libelle', $centre)->first();
    }
    /**
     * Check one center
     * @param string $role
     */
    public function hasCentre($id)
    {
        return null !== $this->centres()->where('id', $id)->first();
    }
    #endregion



}
