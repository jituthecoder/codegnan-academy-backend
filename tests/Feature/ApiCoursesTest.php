<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCoursesTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_courses_index_and_show_return_expected_fields()
    {
        $course = Course::create([
            'title' => 'API Course',
            'slug' => 'api-course',
            'subtitle' => 'API subtitle',
            'description' => 'Short',
            'content' => 'Full content',
            'feature_image' => null,
        ]);

        $resp = $this->getJson('/api/courses');
        $resp->assertStatus(200)
            ->assertJsonStructure(['status','data'])
            ->assertJsonPath('data.0.slug', 'api-course');

        $show = $this->getJson('/api/courses/api-course');
        $show->assertStatus(200)
            ->assertJsonPath('data.slug', 'api-course')
            ->assertJsonPath('data.title', 'API Course');
    }

    public function test_api_course_accepts_youtube_video_url()
    {
        $course = Course::create([
            'title' => 'YT Course',
            'slug' => 'yt-course',
            'subtitle' => '',
            'description' => '',
            'content' => 'content',
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
        ]);

        $resp = $this->getJson('/api/courses/yt-course');
        $resp->assertStatus(200)
            ->assertJsonPath('data.video_embed_url', 'https://www.youtube.com/embed/dQw4w9WgXcQ');
    }
}
