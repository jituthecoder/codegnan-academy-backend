<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    // GET /api/tests
    public function index()
    {
        $tests = Test::select('id', 'slug', 'title', 'marks', 'minutes', 'questions_count', 'feature_image')
            ->latest()
            ->get()
            ->map(function (Test $t) {
                return [
                    'id' => $t->id,
                    'slug' => $t->slug,
                    'title' => $t->title,
                    'marks' => $t->marks,
                    'minutes' => $t->minutes,
                    'questions_count' => $t->questions_count,
                    'feature_image' => $t->feature_image_url,
                ];
            });

        return response()->json(['status' => true, 'data' => $tests]);
    }

    // GET /api/tests/{slug}
    public function show($slug)
    {
        $test = Test::where('slug', $slug)
            ->select('id','slug','title','marks','minutes','questions_count','attempts_allowed','description','questions','feature_image')
            ->firstOrFail();

        $payload = $test->toArray();
        $payload['feature_image_url'] = $test->feature_image_url;

        // only expose questions if present
        if (empty($payload['questions'])) {
            unset($payload['questions']);
        }

        return response()->json(['status' => true, 'data' => $payload]);
    }
}
