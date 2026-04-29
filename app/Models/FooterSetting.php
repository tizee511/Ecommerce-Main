<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    use HasFactory;


    protected $fillable = [
        'logo',
        'phone',
        'email',
        'address',
        'copyright',
        'social_links',
        'useful_links',
        'useful_links_title',
    ];
}
