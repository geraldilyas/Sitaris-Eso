<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'quantity',
        'condition',
        'status',
        'image',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function getAvailableQuantityAttribute()
    {
        $borrowed = $this->borrowings()
            ->whereIn('status', ['pending', 'approved'])
            ->count();
            
        return $this->quantity - $borrowed;
    }

    // Accessor untuk URL gambar
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            // Return full URL untuk gambar
            return asset('storage/' . $this->image);
        }
        
        // Return gambar default jika tidak ada gambar
        return asset('images/no-image.png');
    }
}