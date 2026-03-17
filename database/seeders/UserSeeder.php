<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Tambahkan ini

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nik' => '20264975003',
            'name' => 'Samuel Charles Ezekiel Rawung',
            'nama_cabang' => 'PW 31',
            'password' => Hash::make('20264975003'),
        ]);
    }
}