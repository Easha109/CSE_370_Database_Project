<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $employee_array = [
        
        [
        'Email'=> 'ifshar.iqbal@bbazaar',
        'Location'=> 'Dhaka',
        'Start_Date'=> '2024-09-01',
        'Salary'=> 100000,
        'Type'=> 'Full-time',
        'Designation'=> 'Full Stack Developer',
        'Name'=> 'Ifshar Iqbal',
        'Phone'=> '11111111111',
        'Password'=> 'ifshar',
        ],

        [
        'Email'=> 'siffat.ara.easha@bbazaar',
        'Location'=> 'Dhaka',
        'Start_Date'=> '2024-09-02',
        'Salary'=> 100000,
        'Type'=> 'Full-time',
        'Designation'=> 'Front End Developer',
        'Name'=> 'Siffat Ara Easha',
        'Phone'=> '22222222222',
        'Password'=> 'easha',
        ],
        
        [
        'Email'=> 'mazharul.islam@bbazaar',
        'Location'=> 'Dhaka',
        'Start_Date'=> '2024-09-03',
        'Salary'=> 100000,
        'Type'=> 'Full-time',
        'Designation'=> 'UI/UX Developer',
        'Name'=> 'Mazharul Piyal',
        'Phone'=> '33333333333',
        'Password'=> 'mazharul',
        ],

        [
        'Email'=> 'mohammad.insaf@bbazaar',
        'Location'=> 'Dhaka',
        'Start_Date'=> '2024-09-04',
        'Salary'=> 100000,
        'Type'=> 'Full-time',
        'Designation'=> 'Database Developer',
        'Name'=> 'Mohammad Insaf',
        'Phone'=> '44444444444',
        'Password'=> 'insaf',
        ],

        [
        'Email'=> 'labib.islam@bbazaar',
        'Location'=> 'Dhaka',
        'Start_Date'=> '2024-09-05',
        'Salary'=> 100000,
        'Type'=> 'Full-time',
        'Designation'=> 'Project Manager',
        'Name'=> 'Labib Islam',
        'Phone'=> '55555555555',
        'Password'=> 'labib',
        ]

    ];

    //Inserting them all into dbms, $emp is just a placeholder
    foreach ($employee_array as $emp) {
        Employee::create($emp);
    }

    }
}