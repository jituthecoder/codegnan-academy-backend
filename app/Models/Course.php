<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Course.php
class Course extends Model
{
    /**
     * Default attribute values to avoid NULL DB issues when migrations haven't been applied yet.
     */
    protected $attributes = [
        'description' => '',
        'subtitle' => '',
    ];

    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'description',
        'thumbnail',
        'feature_image',
        'video',
        'video_url',
        'content',
    ];

    // return a public URL for the course image (if one exists)
    public function getFeatureImageUrlAttribute()
    {
        if (! $this->feature_image && ! $this->thumbnail) {
            return null;
        }

        $path = $this->feature_image ?? $this->thumbnail;
        return $path ? asset('storage/' . ltrim($path, '/')) : null;
    }

    // return an embeddable youtube url when a video_url is provided
    public function getVideoEmbedUrlAttribute()
    {
        if (! $this->video_url) {
            return null;
        }

        // crude YouTube link -> embed conversion (handles common formats)
        $u = $this->video_url;
        if (preg_match('/(?:v=|youtu\.be\/|embed\/)([A-Za-z0-9_-]{6,11})/', $u, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return $this->video_url; // fallback to the raw URL
    }
}
