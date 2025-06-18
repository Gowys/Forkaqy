<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'order',
        'type',
        'status',
        'guest_email',
        'is_visible'
    ];

    protected $casts = [
        'is_visible' => 'boolean'
    ];

    // Scope untuk FAQ yang dibuat admin
    public function scopeAdminCreated($query)
    {
        return $query->where('type', 'admin_created');
    }

    // Scope untuk pertanyaan dari guest
    public function scopeGuestQuestions($query)
    {
        return $query->where('type', 'guest_question');
    }

    // Scope untuk FAQ yang visible
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    // Scope untuk FAQ yang published
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}