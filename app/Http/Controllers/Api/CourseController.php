<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // GET /api/courses
    public function index()
    {
        $courses = Course::select('id', 'slug', 'title', 'subtitle', 'thumbnail', 'feature_image')
            ->latest()
            ->get()
            ->map(function (Course $c) {
                return [
                    'id' => $c->id,
                    'slug' => $c->slug,
                    'title' => $c->title,
                    'subtitle' => $c->subtitle,
                    'thumbnail' => $c->thumbnail ? asset('storage/' . ltrim($c->thumbnail, '/')) : null,
                    'feature_image' => $c->feature_image_url,
                ];
            });

        return response()->json(['status' => true, 'data' => $courses]);
    }

    // GET /api/courses/{slug}
    public function show($slug)
    {
        $course = Course::where('slug', $slug)
            ->select('id','slug','title','subtitle','description','content','thumbnail','feature_image','video','video_url')
            ->firstOrFail();

        $payload = $course->toArray();
        $payload['feature_image_url'] = $course->feature_image_url;
        $payload['video_embed_url'] = $course->video_embed_url;

        return response()->json(['status' => true, 'data' => $payload]);
    }
}
