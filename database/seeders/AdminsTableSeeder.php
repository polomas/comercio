<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     $password = Hash::make('admin123');
         $admin = new Admin;
         $admin->name = 'Oswaldo Amay';
         $admin->role = 'admin';
         $admin->mobile = '1234567890';
         $admin->email = 'oswaldoamay@gmail.com';
         $admin->password = $password;
         $admin->status = '1';
         $admin->save();
          
         $admin = new Admin;
         $admin->name = 'Pol';
         $admin->role = 'subadmin';
         $admin->mobile = '1234567890';
         $admin->email = 'pol@gmail.com';
         $admin->password = $password;
         $admin->status = '1';
         $admin->save();

        $admin = new Admin;
        $admin->name = 'John Doe';
        $admin->role = 'subadmin';
        $admin->mobile = '0987654321';
        $admin->email = 'johndoe@gmail.com';
        $admin->password = $password;
        $admin->status = '1';
        $admin->save();

    }
}
    

       