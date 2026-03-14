<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    // ✅ Check this $fillable array exists with all your form fields
    protected $fillable = [
        'name',
        'company',
        'locations',
        'region',
        'technologies',
        'services',
        'contact_time',
    ];
}