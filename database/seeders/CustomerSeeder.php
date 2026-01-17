<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $customer_array = [
        
        [
            'Name'=> 'Mohammad Rahman',
            'Email'=> 'm.rahman1@example.com',
            'Username'=> 'mrahman_25_dhan1207',
            'Date_of_Birth'=> '1998-05-14',
            'Zip_Code'=> '1207',
            'Address'=> 'House 15, Road 10, Dhanmondi, Dhaka',
            'Password'=> 'Password123!',
            'Phone'=> '+8801712345678'
        ],
        
        [
            'Name'=> 'Fatema Begum',
            'Email'=> 'f.begum@example.com',
            'Username'=> 'f.begum_030322_uttara',
            'Date_of_Birth'=> '1993-03-22',
            'Zip_Code'=> '1216',
            'Address'=> 'Flat 2B, Sector 7, Uttara, Dhaka',
            'Password'=> 'Fatema2023!',
            'Phone'=> '+8801812345678'
        ],

        [
            'Name'=> 'Sayed Ahmed',
            'Email'=> 's.ahmed@example.com',
            'Username'=> 'sayedA_1995_gulshan',
            'Date_of_Birth'=> '1995-07-18',
            'Zip_Code'=> '1000',
            'Address'=> 'Block C, Gulshan Avenue, Dhaka',
            'Password'=> 'Ahmed@321',
            'Phone'=> '+8801912345678'
        ],

        [
            'Name'=> 'Ayesha Karim',
            'Email'=> 'a.karim@example.com',
            'Username'=> 'akarim_ayesha88_4100',
            'Date_of_Birth'=> '1988-01-30',
            'Zip_Code'=> '4100',
            'Address'=> 'Road 5, Panchlaish, Chattogram',
            'Password'=> 'Ayesha7890!',
            'Phone'=> '+8801710987654'
        ],

        [
            'Name'=> 'Imran Hossain',
            'Email'=> 'i.hossain@example.com',
            'Username'=> 'ihossain_22_imran',
            'Date_of_Birth'=> '2001-02-12',
            'Zip_Code'=> '1230',
            'Address'=> 'Block A, Sector 10, Uttara, Dhaka',
            'Password'=> 'Imran_890',
            'Phone'=> '+8801876543210'
        ],

        [
            'Name'=> 'Razia Akter',
            'Email'=> 'r.akter@example.com',
            'Username'=> 'raziaR_940921_rajshahi',
            'Date_of_Birth'=> '1994-09-21',
            'Zip_Code'=> '6000',
            'Address'=> 'Shah Mokhdum Avenue, Rajshahi',
            'Password'=> 'Razia!456',
            'Phone'=> '+8801934567890'
        ],

        [
            'Name'=> 'Abdul Jalil',
            'Email'=> 'a.jalil@example.com',
            'Username'=> 'abdulJ_pabna83',
            'Date_of_Birth'=> '1983-11-11',
            'Zip_Code'=> '5800',
            'Address'=> 'Kadirganj Road, Pabna',
            'Password'=> 'AbdulJalil123',
            'Phone'=> '+8801709876543'
        ],

        [
            'Name'=> 'Shahana Parvin',
            'Email'=> 's.parvin@example.com',
            'Username'=> 'shahanaP_91_ctg',
            'Date_of_Birth'=> '1991-04-08',
            'Zip_Code'=> '4700',
            'Address'=> 'House 3, Sholoshahar, Chattogram',
            'Password'=> 'Shahana789!',
            'Phone'=> '+8801823456789'
        ],

        [
            'Name'=> 'Mizanur Rahman',
            'Email'=> 'm.rahman2@example.com',
            'Username'=> 'mizanurR_97_narayanganj',
            'Date_of_Birth'=> '1997-06-19',
            'Zip_Code'=> '1400',
            'Address'=> 'Sonargaon Road, Narayanganj',
            'Password'=> 'Mizanur_123',
            'Phone'=> '+8801701234567'
        ],

        [
            'Name'=> 'Tania Islam',
            'Email'=> 't.islam@example.com',
            'Username'=> 't.islam_24_tania2100',
            'Date_of_Birth'=> '1999-12-02',
            'Zip_Code'=> '2100',
            'Address'=> 'Chashara, Narayanganj',
            'Password'=> 'Tania2024!',
            'Phone'=> '+8801945671234'
        ]


    ];

    //Inserting them all into dbms, $emp is just a placeholder
    foreach ($customer_array as $cust) {
        Customer::create($cust);
    }

    }
}
