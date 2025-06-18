<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalyticsSnapshot extends Model
{
    protected $fillable = [
        'total_views', 
        'click_through_rate', 
        'whatsapp_clicks',
        'top_links',
        'top_products',
        'start_date',
        'end_date'
    ];
    
    protected $casts = [
        'top_links' => 'array',
        'top_products' => 'array',
        'start_date' => 'date',
        'end_date' => 'date'
    ];
}
