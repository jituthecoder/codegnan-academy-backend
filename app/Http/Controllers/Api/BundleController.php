<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bundle;

class BundleController extends Controller
{
    public function index()
    {
        $data = Bundle::select('id','slug','title','number_of_courses','price','feature_image','expires_on')
            ->latest()
            ->get()
            ->map(function (Bundle $b) {
                return [
                    'id' => $b->id,
                    'slug' => $b->slug,
                    'title' => $b->title,
                    'number_of_courses' => $b->number_of_courses,
                    'price' => (string) $b->price,
                    'expires_on' => $b->expires_on ? $b->expires_on->toDateString() : null,
                    'feature_image' => $b->feature_image_url,
                ];
            });

        return response()->json(['status' => true, 'data' => $data]);
    }

    public function show($slug)
    {
        $bundle = Bundle::where('slug', $slug)
            ->select('id','slug','title','description','number_of_courses','price','feature_image','expires_on')
            ->firstOrFail();

        $payload = $bundle->toArray();
        $payload['feature_image_url'] = $bundle->feature_image_url;

        return response()->json(['status' => true, 'data' => $payload]);
    }
}
