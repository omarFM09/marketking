<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\User;

class CreateRoles extends Migration
{

    public function up()
    {
 
        //$role1 = Role::create(['name' => 'administrador']);
        //$role2 = Role::create(['name' => 'recepcion']);

        //$user = User::find(1);
        //$user->assignRole($role1);
    }

    public function down()
    {
        //Schema::dropIfExists('roles');
    }
}
