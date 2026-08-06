<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable =[
'category','description','title','location','about','feature_1_title','feature_1_description','feature_2_title','feature_2_description','feature_3_title','feature_3_description','image_1','image_2','image_3','is_active',
    ];
}
