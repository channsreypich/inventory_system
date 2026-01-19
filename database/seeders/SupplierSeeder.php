<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Supplier::create([
                'code' => 'SUP-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'name' => "Supplier $i",
                'phone' => '011000' . $i,
                'email' => "supplier$i@mail.com",
                'address' => 'Phnom Penh',
                'note' => null,
                'file_photo' => null,
                'status' => 'active',
            ]);
        }
    }
}
