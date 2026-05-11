<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'description', 'food_category_id'];

    public function foodCategory()
    {
        return $this->belongsTo(FoodCategory::class);
    }
}