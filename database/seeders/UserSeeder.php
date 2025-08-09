<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    protected $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function run(): void
    {
        $this->users->create([
            "nama" => "Administrator",
            "username" => "admin123",
            "password" => bcrypt("password"),
            "role" => "admin",
            "status" => "1"
        ]);
    }
}
