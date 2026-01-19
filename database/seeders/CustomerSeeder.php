<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {

        for ($i = 1; $i <= 15; $i++) {
            Customer::create([
                'code' => 'CUST-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'name' => "Customer $i",
                'company' => "Company $i",
                'phone' => '012000' . $i,
                'email' => "customer$i@mail.com",
                'address' => 'Phnom Penh',
                'note' => null,
                'photo' => null,
                'status' => 'active',
            ]);
        }
    }
}
