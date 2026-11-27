<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * Get the category that owns this product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the resolved image URL, falling back to a local placeholder if missing.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && $this->image !== 'default.jpg') {
            if (Storage::disk('public')->exists($this->image)) {
                return asset('storage/' . $this->image);
            }

            if (file_exists(public_path($this->image))) {
                return asset($this->image);
            }
        }

        return asset('images/placeholder-snack.svg');
    }

    /**
     * Format price in Indonesian Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format((float) $this->price, 0, ',', '.');
    }
}
