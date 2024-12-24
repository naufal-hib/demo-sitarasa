<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;

class LaratrustSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->truncateLaratrustTables();

        $config = Config::get('laratrust_seeder.roles_structure');

        if ($config === null) {
            $this->command->error("The configuration has not been published. Did you run `php artisan vendor:publish --tag=\"laratrust-seeder\"`");
            $this->command->line('');
        }

        $mapPermission = collect(config('laratrust_seeder.permissions_map'));

        foreach ($config as $key => $modules) {

            // Create a new role
            $role = \App\Models\Role::firstOrCreate([
                'name' => $key,
                'display_name' => ucwords(str_replace('_', ' ', $key)),
                'description' => ucwords(str_replace('_', ' ', $key))
            ]);
            $permissions = [];

            $this->command->info('Creating Role ' . strtoupper($key));

            // Reading role permission modules
            foreach ($modules as $module => $value) {

                foreach (explode(',', $value) as $perm) {

                    $permissionValue = $mapPermission->get($perm);

                    $permissions[] = \App\Models\Permission::firstOrCreate([
                        'name' => $module . '-' . $permissionValue,
                        'display_name' => ucfirst($permissionValue) . ' ' . ucfirst($module),
                        'description' => ucfirst($permissionValue) . ' ' . ucfirst($module),
                    ])->id;

                    $this->command->info('Creating Permission to ' . $permissionValue . ' for ' . $module);
                }
            }

            // Add all permissions to the role
            $role->permissions()->sync($permissions);

            // if (Config::get('laratrust_seeder.create_users')) {
            //     $this->command->info("Creating '{$key}' user");
            //     // Create default user for each role
            //     $user = \App\Models\User::create([
            //         'name' => ucwords(str_replace('_', ' ', $key)),
            //         'username' => strtolower($key),
            //         'email' => $key . '@app.test',
            //         'password' => bcrypt('password'),
            //         'email_verified_at' => \Carbon\Carbon::now(),
            //     ]);
            //     $user->addRole($role);
            // }
        }
        $this->createSpecificUsers();
    }

    public function createSpecificUsers()
    {
        $superadminRole = Role::where('name', 'superadmin')->first();
        $admindaerah = Role::where('name', 'admindaerah')->first();
        $admindesa = Role::where('name', 'admindesa')->first();
        $adminkelompok = Role::where('name', 'adminkelompok')->first();
        $user = Role::where('name', 'user')->first();

        $superadmin = User::create([
            'name' => 'Muh Naufal Hibatulloh',
            'username' => 'naufal_hib',
            'email' => 'naufalingganteng@gmail.com',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
            'group_id' => 11,
            'village_id' => 2,
        ]);

        $adminda = User::create([
            'name' => 'Admin Daerah',
            'username' => 'admin_dae',
            'email' => 'admin_da@gmail.com',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
            'group_id' => 14,
            'village_id' => 2,
        ]);

        $admindes = User::create([
            'name' => 'Admin Desa',
            'username' => 'admin_des',
            'email' => 'admin_de@gmail.com',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
            'group_id' => 13,
            'village_id' => 2,
        ]);

        $adminkel = User::create([
            'name' => 'Admin Kelompok',
            'username' => 'admin_kel',
            'email' => 'admin_ke@gmail.com',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
            'group_id' => 11,
            'village_id' => 2,
        ]);

        $user = User::create([
            'name' => 'User',
            'username' => 'user',
            'email' => 'user@gmail.com',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
            'group_id' => 11,
            'village_id' => 2,
        ]);


        $superadmin->addRole($superadminRole);
        $adminda->addRole($admindaerah);
        $admindes->addRole($admindesa);
        $adminkel->addRole($adminkelompok);
        $user->addRole($user);
    }

    /**
     * Truncates all the laratrust tables and the users table
     *
     * @return  void
     */
    public function truncateLaratrustTables()
    {
        $this->command->info('Truncating User, Role and Permission tables');
        Schema::disableForeignKeyConstraints();

        DB::table('permission_role')->truncate();
        DB::table('permission_user')->truncate();
        DB::table('role_user')->truncate();

        if (Config::get('laratrust_seeder.truncate_tables')) {
            DB::table('roles')->truncate();
            DB::table('permissions')->truncate();

            if (Config::get('laratrust_seeder.create_users')) {
                $usersTable = (new \App\Models\User)->getTable();
                DB::table($usersTable)->truncate();
            }
        }

        Schema::enableForeignKeyConstraints();
    }
}