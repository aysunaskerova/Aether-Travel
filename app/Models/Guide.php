<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable=[
       'name','surname','role','position','description','instagram','twitter','linkedin','facebook','email',
        'address','experience_years','countries_count','happy_tourists','rating','image'

    ];
}
