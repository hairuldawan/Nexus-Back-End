<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {

        // ambil semua data dari table 'departments'
        $departments = Department::all();

        // Buat 1 user dengan role sebagai admin 
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@abc.com',
            'password' => Hash::make('password'), //Guna hash untuk encrypt passwor
            'department_id' => $departments[0]->id, // ambil ID [HR] dari departments pertama dalam table department
        ]);
        // Assign role kepada admin
        $admin->assignRole('admin');

        // Create 4 manager dan guna array
        /*
        ** Index [0] = HR
        ** Index [1] = Finance
        ** Index [2] = IT
        ** iNDEX [3] = Marketing
        ** Index [4] = Operations
        */

        $managers = [
            ['name' => 'Syahiran', 'email' => 'syahirah@abc.com', 'dept' => 0],
            ['name' => 'Syamsul', 'email' => 'syamsul@abc.com', 'dept' => 1],
            ['name' => 'Farouk', 'email' => 'farouk@abc.com', 'dept' => 2],
            ['name' => 'Izzati', 'email' => 'izzati@abc.com', 'dept' => 3],
        ];

        foreach ($managers as $manager) {
            $seederUser = User::create([
                'name' => $manager['name'],
                'email' => $manager['email'],
                'password' => Hash::make('password'),
                'department_id' => $departments[$manager['dept']]->id,
            ]);
            
            // Assig role kepada manager
            $seederUser->assignRole('manager');
        }

        /* 
        ** Create 7 employee
        ** 2 HR
        ** 2 Finance
        ** 1 IT
        ** 1 Marketing
        ** 1 Operation
        */

        $employees = [
            ['name' => 'Ija', 'email' => 'ija@abc.com', 'dept' => 0],
            ['name' => 'Zaid', 'email' => 'zaid@abc.com', 'dept' => 1],
            ['name' => 'Firdaus', 'email' => 'firdaus@abc.com', 'dept' => 2],
            ['name' => 'Thaza', 'email' => 'thaza@abc.com', 'dept' => 3],
            ['name' => 'Arif', 'email' => 'arif@abc.com', 'dept' => 4],
            ['name' => 'Lina', 'email' => 'lina@abc.com', 'dept' => 0],
            ['name' => 'Syafiq', 'email' => 'syafiq@abc.com', 'dept' => 1],
        ];

        foreach ($employees as $employee) {
            $seederUser = User::create([
                'name' => $employee['name'],
                'email' => $employee['email'],
                'password' => Hash::make('password'),
                'department_id' => $departments[$employee['dept']]->id,
            ]);

            // Assign role seeder ni sebgai employee
            $seederUser->assignRole('employee');
        }
    }
}
