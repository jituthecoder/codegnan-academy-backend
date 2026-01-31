<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCoursesValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_validation_errors_when_creating_course_missing_required_fields()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Incomplete course'
                // missing description (optional) & content (required)
            ]);

        // description is now optional; only content should be required
        $response->assertSessionHasErrors(['content']);
        $this->assertFalse(session()->has('errors') && session('errors')->has('description'));
    }

    public function test_non_admin_cannot_access_admin_dashboard()
    {
        $user = User::create([
            'name' => 'Student',
            'email' => 'student@example.test',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);
    }

    public function test_admin_can_create_course_with_optional_description_and_upload_media()
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin2',
            'email' => 'admin2@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $image = \Illuminate\Http\UploadedFile::fake()->create('cover.jpg', 100);
        $video = \Illuminate\Http\UploadedFile::fake()->create('intro.mp4', 1024); // 1MB

        $response = $this->actingAs($admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Course with media',
                'content' => 'full content here',
                'feature_image' => $image,
                'video' => $video,
                // description omitted (optional)
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('courses', ['title' => 'Course with media']);

        $course = \App\Models\Course::where('title', 'Course with media')->first();
        // ensure description was coerced to non-null value (defensive behaviour)
        $this->assertSame('', $course->description);

        if (\Illuminate\Support\Facades\Schema::hasColumn('courses', 'feature_image')) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($course->feature_image);
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('courses', 'video')) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($course->video);
        }

        // now assert a youtube link can be stored instead of an uploaded video
        $response2 = $this->actingAs($admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Course with youtube',
                'content' => 'content',
                'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            ]);

        $response2->assertSessionHasNoErrors();
        $this->assertDatabaseHas('courses', ['title' => 'Course with youtube']);
        if (\Illuminate\Support\Facades\Schema::hasColumn('courses', 'video_url')) {
            $this->assertDatabaseHas('courses', ['video_url' => 'https://youtu.be/dQw4w9WgXcQ']);
        }

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('courses', ['title' => 'Course with media']);

        $course = \App\Models\Course::where('title', 'Course with media')->first();
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($course->feature_image);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($course->video);
    }
}
