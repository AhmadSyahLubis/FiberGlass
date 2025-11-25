<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'price', 'stock', 'description', 'image', 'specifications'];

    protected $casts = [
        'specifications' => 'array',
    ];
    
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_menu');
    }
}
