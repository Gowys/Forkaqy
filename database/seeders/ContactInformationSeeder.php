<?php

namespace Database\Seeders;

use App\Models\ContactInformation;
use Illuminate\Database\Seeder;

class ContactInformationSeeder extends Seeder
{
    public function run()
    {
        ContactInformation::create([
            'contact_email' => 'contact@forkaqy.com',
            'order_email' => 'orders@forkaqy.com',
            'phone' => '+62 21 1234 5678',
            'customer_service_hours' => '9AM-5PM WIB',
            'address' => 'Jl. Stasiun Besar No. 1, Jakarta Pusat',
            'shopee_url' => 'https://shopee.co.id',
            'tokopedia_url' => 'https://tokopedia.com',
            'tiktok_url' => 'https://tiktok.com',
        ]);
    }
}