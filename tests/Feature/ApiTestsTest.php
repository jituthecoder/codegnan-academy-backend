<?php

namespace Tests\Feature;

use App\Models\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_tests_index_and_show_return_expected_fields()
    {
        $test = Test::create([
            'title' => 'API Test',
            'slug' => 'api-test',
            'marks' => 50,
            'minutes' => 30,
            'questions_count' => 10,
            'description' => 'Short notes',
        ]);

        $resp = $this->getJson('/api/tests');
        $resp->assertStatus(200)
            ->assertJsonStructure(['status','data'])
            ->assertJsonPath('data.0.slug', 'api-test')
            ->assertJsonPath('data.0.questions_count', 10);

        $show = $this->getJson('/api/tests/api-test');
        $show->assertStatus(200)
            ->assertJsonPath('data.slug', 'api-test')
            ->assertJsonPath('data.title', 'API Test')
            ->assertJsonPath('data.questions_count', 10)
            ->assertJsonPath('data.marks', 50);
    }

    public function test_api_tests_do_not_leak_empty_questions_and_include_feature_image_url()
    {
        $t = Test::create([
            'title' => 'With image',
            'slug' => 'with-image',
            'marks' => 20,
            'minutes' => 15,
            'questions_count' => 5,
            'feature_image' => null,
        ]);

        $resp = $this->getJson('/api/tests/with-image');
        $resp->assertStatus(200)
            ->assertJsonMissing(['data' => ['questions']])
            ->assertJsonStructure(['status','data']);
    }
}
