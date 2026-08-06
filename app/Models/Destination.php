<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable=[
        'title', 'region', 'date', 'duration_days', 'price', 'description',
        'highlight_1', 'highlight_1_desc', 'highlight_1_img',
        'highlight_2', 'highlight_2_desc', 'highlight_2_img',
        'highlight_3', 'highlight_3_desc', 'highlight_3_img',
        'price_standard', 'price_family', 'price_business',
        'standard_days', 'family_days', 'business_days', 'image','type'

    ];
}
