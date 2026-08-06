<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable =[
        'title','category','location','description','price_per_person','currency','cover_image',
        'is_active'
        ];
}
