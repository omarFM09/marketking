<?php

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;  // Asegúrate de importar la clase Str
use App\User;
use Spatie\Permission\Models\Role;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    { 
        DB::table('users')->insert([
            'name' => 'Administrador',
            'email' => 'karofit@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('karofitclave'), // Asegúrate de usar un password seguro
            'remember_token' => Str::random(60), // Cambiado a Str::random()
        ]);

        $role1 = Role::firstOrCreate(['name' => 'administrador']);
        $role2 = Role::firstOrCreate(['name' => 'recepcion']);

        // Asignar el rol al usuario
        $user = User::find(1);
        $user->assignRole($role1);
    }
}
