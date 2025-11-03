<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'active'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getWhatsappLinkAttribute()
    {
        $message = "Olá! Gostaria de saber mais sobre o produto: {$this->name}\n";
        $message .= "Preço: R$ " . number_format($this->price, 2, ',', '.');

        return "https://wa.me/?text=" . urlencode($message);
    }
}
