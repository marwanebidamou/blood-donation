<?php

use Illuminate\Database\Seeder;

class RoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role_employee = new \App\Role();
        $role_employee->name = 'Gestion des employées';
        $role_employee->description = 'Gestion des employées';
        $role_employee->save();
        $role_manager = new \App\Role();
        $role_manager->name = 'Gestion des donneurs';
        $role_manager->description = 'Gestion des donneurs';
        $role_manager->save();
    }
}
