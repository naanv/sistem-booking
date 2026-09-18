<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@booking.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@booking.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        Room::insert([
            [
                'name'        => 'Aula Lantai 4',
                'location'    => 'Gedung Utama, Lantai 4',
                'capacity'    => 200,
                'description' => 'Aula besar untuk acara formal dan seminar',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Aula STIE',
                'location'    => 'Gedung STIE, Lantai 1',
                'capacity'    => 150,
                'description' => 'Aula untuk kegiatan akademik dan presentasi',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}