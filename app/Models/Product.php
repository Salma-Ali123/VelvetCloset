<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory; 

    protected $fillable = [
        'name', 'description', 'price', 'image', 'is_featured', 'category_id'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function wishlistedBy(){
        return $this->hasMany(Wishlist::class);
    }
}