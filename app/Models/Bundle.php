<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bundle extends Model
{
    protected $casts = [
        'number_of_courses' => 'integer',
        'price' => 'decimal:2',
        'expires_on' => 'date',
    ];

    /**
     * Defensive defaults so code works before migrations are run in tests/dev environments.
     */
    protected $attributes = [
        'description' => '',
        'number_of_courses' => 0,
        'price' => 0.00,
    ];

    protected $fillable = [
        'slug',
        'title',
        'description',
        'feature_image',
        'number_of_courses',
        'price',
        'expires_on',
    ];

    public function getFeatureImageUrlAttribute()
    {
        if (empty($this->attributes['feature_image'])) {
            return null;
        }

        return asset('storage/' . ltrim($this->attributes['feature_image'], '/'));
    }
}
