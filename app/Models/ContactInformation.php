<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_email',
        'order_email',
        'phone',
        'customer_service_hours',
        'address',
        'shopee_url',
        'tokopedia_url',
        'tiktok_url',
        'whatsapp_group_url'   
    ];
}