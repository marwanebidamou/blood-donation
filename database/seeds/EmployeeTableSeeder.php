<?php

use Illuminate\Database\Seeder;

class EmployeeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role_gstEmp = \App\Role::where('name', 'Gestion des employées')->first();
        $role_gstDon  = \App\Role::where('name', 'Gestion les donneurs')->first();
        $user = new \App\User();
        $user->nom = 'Admin';
        $user->prenom = 'Admin';
        $user->email = 'admin@example.com';
        $user->sexe = 'M';

        $user->password = Hash::make(env('ADMIN_PASSWORD'));

        //return dd($user);
        $user->save();
        $emp = new \App\Employee();
        $user->employee()->save($emp);

        $emp->roles()->attach($role_gstEmp);
        $emp->roles()->attach($role_gstDon);
    }
}
