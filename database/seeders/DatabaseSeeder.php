<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(ContentSeeder::class);
        $accounts = [
            [
                'name' => 'Muhammad Haikal',
                'email' => 'warga@siagamanado.id',
                'role' => User::ROLE_MASYARAKAT,
                'phone' => '081234567890',
                'address' => 'Kec. Malalayang, Kota Manado, Sulawesi Utara',
                'unit' => null,
            ],
            [
                'name' => 'Admin SiagaManado',
                'email' => 'admin@siagamanado.id',
                'role' => User::ROLE_ADMIN_SIAGAMANADO,
                'phone' => '08114300112',
                'address' => 'Pusat Informasi SiagaManado, Kota Manado',
                'unit' => 'Super Admin Portal',
            ],
            [
                'name' => 'Karel Sumilat',
                'email' => 'petugas@siagamanado.id',
                'role' => User::ROLE_PETUGAS_BPBD,
                'phone' => '081244219981',
                'address' => 'Posko Komando Tikala, Kota Manado',
                'unit' => 'Regu Alfa',
            ],
            [
                'name' => 'Operator BPBD',
                'email' => 'bpbd@siagamanado.id',
                'role' => User::ROLE_ADMIN_BPBD,
                'phone' => '08114311200',
                'address' => 'Pusdalops BPBD Kota Manado',
                'unit' => 'Piket 1 - Siaga',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                array_merge($account, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
