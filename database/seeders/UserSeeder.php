<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        $comptes = [
            [
                'nom'      => 'Ndao',
                'prenom'   => 'Mama Atta',
                'email'    => 'direction@caretrack.sn',
                'role'     => 'direction',
            ],
            [
                'nom'      => 'Diop',
                'prenom'   => 'Cheikh',
                'email'    => 'medecin@caretrack.sn',
                'role'     => 'medecin',
            ],
            [
                'nom'      => 'Sow',
                'prenom'   => 'Ibrahima',
                'email'    => 'infirmier@caretrack.sn',
                'role'     => 'infirmier',
            ],
            [
                'nom'      => 'Seck',
                'prenom'   => 'Dame',
                'email'    => 'admin@caretrack.sn',
                'role'     => 'administrateur',
            ],
        ];

        foreach ($comptes as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'nom'      => $data['nom'],
                    'prenom'   => $data['prenom'],
                    'role'     => $data['role'],
                    'password' => Hash::make('password'),
                    'actif'    => true,
                ]
            );
        }
    }
}
