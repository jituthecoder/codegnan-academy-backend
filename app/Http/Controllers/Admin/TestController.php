<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Str;

class TestController extends Controller
{
    public function index()
    {
        $tests = Test::latest()->paginate(12);
        return view('admin.tests.index', compact('tests'));
    }

    public function create()
    {
        return view('admin.tests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'marks' => 'required|integer|min:0',
            'minutes' => 'required|integer|min:0',
            'questions_count' => 'required|integer|min:1|max:1000',
            'test_number' => 'nullable|integer|min:1',
            'attempts_allowed' => 'nullable|integer|min:1',
            'feature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['title']);
        // persist the admin-provided questions_count; do NOT generate empty question bodies here
        $data['questions_count'] = (int) $data['questions_count'];

        // handle feature image upload
        if ($request->hasFile('feature_image')) {
            $data['feature_image'] = $request->file('feature_image')->store('tests', 'public');
        }

        Test::create($data);

        return redirect()->route('admin.tests.index')->with('success', 'Test created');
    }

    public function edit(Test $test)
    {
        return view('admin.tests.edit', compact('test'));
    }

    public function update(Request $request, Test $test)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'marks' => 'required|integer|min:0',
            'minutes' => 'required|integer|min:0',
            'questions_count' => 'required|integer|min:1|max:1000',
            'test_number' => 'nullable|integer|min:1',
            'attempts_allowed' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = Str::slug($data['title']);
        $data['questions_count'] = (int) $data['questions_count'];

        if ($request->hasFile('feature_image')) {
            // delete old
            if ($test->feature_image) {
                Storage::disk('public')->delete($test->feature_image);
            }
            $data['feature_image'] = $request->file('feature_image')->store('tests', 'public');
        }

        $test->update($data);

        return redirect()->route('admin.tests.index')->with('success', 'Test updated');
    }

    public function destroy(Test $test)
    {
        $test->delete();
        return redirect()->route('admin.tests.index')->with('success', 'Test deleted');
    }

    protected function normalizeQuestions($input)
    {
        if (is_array($input)) {
            return $input;
        }

        if (! $input) {
            return null;
        }

        // accept newline or comma separated list
        $items = preg_split('/[\r\n,]+/', trim($input));
        $items = array_values(array_filter(array_map('trim', $items)));
        return $items ?: null;
    }
}
