<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bundle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Str;

class BundleController extends Controller
{
    public function index()
    {
        $bundles = Bundle::latest()->get();
        return view('admin.bundles.index', compact('bundles'));
    }

    public function create()
    {
        return view('admin.bundles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'feature_image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'number_of_courses' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'expires_on' => 'nullable|date',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->filled('description') ? $request->description : '',
            'number_of_courses' => $request->filled('number_of_courses') ? (int) $request->number_of_courses : 0,
            'price' => $request->filled('price') ? $request->price : 0.00,
            'expires_on' => $request->filled('expires_on') ? $request->expires_on : null,
        ];

        if ($request->hasFile('feature_image') && Schema::hasColumn('bundles', 'feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('bundles', 'public');
        }

        Bundle::create($data);

        return redirect()->route('admin.bundles.index')
            ->with('success', 'Bundle created successfully');
    }

    public function edit(Bundle $bundle)
    {
        return view('admin.bundles.edit', compact('bundle'));
    }

    public function update(Request $request, Bundle $bundle)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'feature_image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'number_of_courses' => 'nullable|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'expires_on' => 'nullable|date',
        ]);

        $data = $request->only(['title', 'description']);
        $data['number_of_courses'] = $request->filled('number_of_courses') ? (int) $request->number_of_courses : ($bundle->number_of_courses ?? 0);
        $data['price'] = $request->filled('price') ? $request->price : ($bundle->price ?? 0.00);
        $data['expires_on'] = $request->filled('expires_on') ? $request->expires_on : ($bundle->expires_on ?? null);

        if ($request->hasFile('feature_image') && Schema::hasColumn('bundles', 'feature_image')) {
            if (! empty($bundle->feature_image)) {
                Storage::disk('public')->delete($bundle->feature_image);
            }
            $data['feature_image'] = $request->file('feature_image')->store('bundles', 'public');
        }

        $bundle->update($data);

        return redirect()->route('admin.bundles.index')
            ->with('success', 'Bundle updated successfully');
    }

    public function destroy(Bundle $bundle)
    {
        $bundle->delete();

        return redirect()->route('admin.bundles.index')
            ->with('success', 'Bundle deleted successfully');
    }
}
