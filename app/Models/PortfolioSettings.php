<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioSettings extends Model
{
    protected $fillable = [
        'about_intro',
        'about_body',
        'contact_email',
        'contact_phone',
        'contact_whatsapp',
    ];
}
