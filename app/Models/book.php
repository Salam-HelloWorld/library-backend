<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

   protected $fillable = [
    'category_id',
    'title',
    'title_ar',
    'author',
    'author_ar',
    'quantity',
    'price',
    'description',
    'description_ar',
    'cover',
];

    protected $table = 'books';

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
