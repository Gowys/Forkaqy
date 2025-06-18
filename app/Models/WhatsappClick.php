<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappClick extends Model
{
    protected $table = "whatsapp_clicks";
    protected $fillable = [ 
        'ip_address',
        'user_agent',
        // 'clicked_at'
    ];
    
    protected $casts = [
        'clicked_at' => 'datetime'
    ];
}