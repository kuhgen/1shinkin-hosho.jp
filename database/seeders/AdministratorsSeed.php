<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministratorsSeed extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Administrator::truncate();

        $administrator = new \App\Models\Administrator();
        $administrator->name = '管理者';
        $administrator->user_id = 'admin';
        $administrator->password = Hash::make('password');
        $administrator->save();
    }
}
