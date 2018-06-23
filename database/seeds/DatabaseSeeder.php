<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(VillesTableSeeder::class);

        $this->call(FonctionTableSeeder::class);


        $this->call(RoleTableSeeder::class);
        // User seeder will use the roles above created.
        $this->call(EmployeeTableSeeder::class);
    }
}
