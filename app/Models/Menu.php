<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    protected $fillable = [
        'restaurant_id',
        'name',
        'description',
        'price',
        'photo_path',
        'status',
    ];

    /**
     * Relationship to the owning restaurant.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Accessor for the public URL of the photo.
     */
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_path
            ? asset('storage/menu/' . $this->photo_path)
            : asset('images/menu-placeholder.png');
    }
}
?>
