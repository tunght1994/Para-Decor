<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CategoryNew extends Model
{
    protected $guarded = [];
    public function news()
    {
        return $this->hasMany(\App\News::class, 'category_new_id');
    }
}
