<?php

// app/Http/Controllers/Admin/CourseController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Str;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required',
            'feature_image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimes:mp4,webm,mov|max:10240',
            'video_url' => 'nullable|url',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            // coalesce nullable inputs to safe defaults so DB constraints won't fail
            'subtitle' => $request->filled('subtitle') ? $request->subtitle : '',
            'description' => $request->filled('description') ? $request->description : '',
            'content' => $request->content,
        ];

        // store uploaded image only if the DB column exists (prevents runtime errors when migration not run)
        if ($request->hasFile('feature_image') && Schema::hasColumn('courses', 'feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('courses', 'public');
        }

        // prefer a provided YouTube/URL over uploading a video file
        if ($request->filled('video_url') && Schema::hasColumn('courses', 'video_url')) {
            $data['video_url'] = $request->video_url;
        } elseif ($request->hasFile('video') && Schema::hasColumn('courses', 'video')) {
            $data['video'] = $request->file('video')->store('courses/videos', 'public');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course created successfully');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required',
            'feature_image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => 'nullable|mimes:mp4,webm,mov|max:10240',
            'video_url' => 'nullable|url',
        ]);

        $data = $request->only(['title', 'subtitle', 'description', 'content']);

        // coerce nullable fields to safe defaults so we don't attempt to insert null into NOT NULL columns
        $data['subtitle'] = $request->filled('subtitle') ? $request->subtitle : ($course->subtitle ?? '');
        $data['description'] = $request->filled('description') ? $request->description : ($course->description ?? '');

        // replace image only if DB column exists
        if ($request->hasFile('feature_image') && Schema::hasColumn('courses', 'feature_image')) {
            if (! empty($course->feature_image)) {
                Storage::disk('public')->delete($course->feature_image);
            }
            $data['feature_image'] = $request->file('feature_image')->store('courses', 'public');
        }

        // prefer video_url if provided (and column exists), otherwise accept uploaded file (if column exists)
        if ($request->filled('video_url') && Schema::hasColumn('courses', 'video_url')) {
            $data['video_url'] = $request->video_url;

            // if there was a previously uploaded video file, remove it
            if (! empty($course->video) && Schema::hasColumn('courses', 'video')) {
                Storage::disk('public')->delete($course->video);
                $data['video'] = null;
            }
        } elseif ($request->hasFile('video') && Schema::hasColumn('courses', 'video')) {
            if (! empty($course->video)) {
                Storage::disk('public')->delete($course->video);
            }
            $data['video'] = $request->file('video')->store('courses/videos', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully');
    }
}
