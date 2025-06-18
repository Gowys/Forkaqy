<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarClick extends Model
{
    protected $table = "navbar_clicks";
    protected $fillable = [
        'menu_item',
        'ip_address',
        'user_agent'
    ];
}