<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'logo', 'title', 'lead_paragraph', 'paragraph_2', 'paragraph_3',
    ];
}