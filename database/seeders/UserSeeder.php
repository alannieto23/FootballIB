<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRoleId = Role::where('name', 'admin')->value('id');

        User::create([
            'first_name'   => 'Admin',
            'last_name'    => 'FootballIB',
            'email'        => 'admin@FootballIB.com',
            'dni'          => '00000000T',
            'phone' => '000000000',
            'password'     => '12345678',
            'role_id'      => $adminRoleId,
        ]);

        $jsonData = file_get_contents(env('APP_TEMP') . 'users.json');
        $usuaris = json_decode($jsonData, true);

        foreach ($usuaris['usuaris']['usuari'] as $user) {
            try {
                User::create([
                    'first_name'   => $user['nom'],
                    'last_name'    => $user['llinatges'],
                    'email'        => $user['email'],
                    'dni'          => $user['dni'],
                    'phone' => $user['telefon'],
                    'password'     => $user['password'],
                    'role_id'      => $adminRoleId,
                ]);
            } catch (\Exception $e) {
                $this->command->info("Error al processar l'usuari '{$user['email']}': " . $e->getMessage());
            }
        }

        User::factory(100)->create([
            'role_id' => Role::where('name', 'visitant')->value('id'),
        ]);
    }
}
