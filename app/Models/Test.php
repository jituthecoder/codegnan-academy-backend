<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $table = 'tests';

    protected $casts = [
        'questions' => 'array',
        'questions_count' => 'integer',
    ];

    protected $fillable = [
        'slug', 'title', 'marks', 'minutes', 'questions', 'questions_count', 'feature_image', 'test_number', 'attempts_allowed', 'description',
    ];

    // feature image public URL
    public function getFeatureImageUrlAttribute()
    {
        if (! empty($this->attributes['feature_image'])) {
            return asset('storage/' . $this->attributes['feature_image']);
        }

        return null;
    }

    public function getQuestionsCountAttribute()
    {
        // prefer the explicit column when present; fall back to counting the questions array for compatibility
        $raw = $this->getAttributeFromArray('questions_count');
        if ($raw !== null) {
            return (int) $raw;
        }

        return is_array($this->questions) ? count($this->questions) : 0;
    }
}
