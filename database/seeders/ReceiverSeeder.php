<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReceiverSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('receivers')->insert([
            ['organization_name' => 'Panti Asuhan Harapan', 'contact_person' => 'Budi', 'phone' => '0811', 'address' => 'Bogor', 'capacity' => 50],
            ['organization_name' => 'Yayasan Kasih Ibu', 'contact_person' => 'Siti', 'phone' => '0812', 'address' => 'Depok', 'capacity' => 120],
            ['organization_name' => 'Panti Yatim Sejahtera', 'contact_person' => 'Andi', 'phone' => '0813', 'address' => 'Jakarta', 'capacity' => 35],
            ['organization_name' => 'Rumah Singgah Peduli', 'contact_person' => 'Rina', 'phone' => '0814', 'address' => 'Bogor', 'capacity' => 80],
            ['organization_name' => 'Yayasan Amal Bakti', 'contact_person' => 'Joko', 'phone' => '0815', 'address' => 'Tangerang', 'capacity' => 150],
            ['organization_name' => 'Panti Asuhan Mulia', 'contact_person' => 'Dewi', 'phone' => '0816', 'address' => 'Bekasi', 'capacity' => 45],
            ['organization_name' => 'Pondok Yatim Dhuafa', 'contact_person' => 'Eko', 'phone' => '0817', 'address' => 'Bogor', 'capacity' => 200],
        ]);
    }
}
