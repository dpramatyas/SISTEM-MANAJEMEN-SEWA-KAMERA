<?php

namespace Database\Seeders;

use App\Models\Camera;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Camera::create([
            'name' => 'Canon EOS R5',
            'brand' => 'Canon',
            'type' => 'Mirrorless',
            'price_per_day' => 500000,
            'status' => 'available',
        ]);

        Camera::create([
            'name' => 'Sony A7 III',
            'brand' => 'Sony',
            'type' => 'Mirrorless',
            'price_per_day' => 400000,
            'status' => 'available',
        ]);

        Camera::create([
            'name' => 'Nikon D850',
            'brand' => 'Nikon',
            'type' => 'DSLR',
            'price_per_day' => 450000,
            'status' => 'available',
        ]);

        Camera::create([
            'name' => 'Fujifilm X-T4',
            'brand' => 'Fujifilm',
            'type' => 'Mirrorless',
            'price_per_day' => 350000,
            'status' => 'available',
        ]);

        Camera::create([
            'name' => 'Panasonic Lumix GH5',
            'brand' => 'Panasonic',
            'type' => 'Mirrorless',
            'price_per_day' => 300000,
            'status' => 'available',
        ]);

        Customer::create([
            'name' => 'John Doe',
            'phone' => '+1234567890',
            'address' => '123 Main Street, New York, NY 10001',
        ]);

        Customer::create([
            'name' => 'Jane Smith',
            'phone' => '+1987654321',
            'address' => '456 Oak Avenue, Los Angeles, CA 90001',
        ]);

        Customer::create([
            'name' => 'Michael Johnson',
            'phone' => '+1122334455',
            'address' => '789 Pine Road, Chicago, IL 60601',
        ]);

        Customer::create([
            'name' => 'Emily Davis',
            'phone' => '+1555666777',
            'address' => '321 Elm Street, Houston, TX 77001',
        ]);

        Customer::create([
            'name' => 'David Wilson',
            'phone' => '+1999888777',
            'address' => '654 Maple Drive, Phoenix, AZ 85001',
        ]);
    }
}
