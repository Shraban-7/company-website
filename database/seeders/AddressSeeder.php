<?php

namespace Database\Seeders;

use App\Models\Address;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run()
    {
        $addresses = [
            [
                'title' => 'Dhaka Office',
                'street' => 'House: 4, Road: 3, Block: J, Banasree',
                'district' => 'Rampura, Dhaka',
                'zip' => '1219',
            ],
            [
                'title' => 'Head Office',
                'street' => 'Beside SANMAR, House: 107, Road:9 O.R. Nizam Rd',
                'district' => 'Chattogram',
                'zip' => '4203',
            ],
        ];

        foreach ($addresses as $address) {
            Address::create($address);
        }
    }
}
