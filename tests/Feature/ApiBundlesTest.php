<?php

namespace Tests\Feature;

use App\Models\Bundle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiBundlesTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_bundles_index_and_show_return_expected_fields()
    {
        $bundle = Bundle::create([
            'title' => 'Starter Pack',
            'slug' => 'starter-pack',
            'description' => 'Short desc',
            'number_of_courses' => 4,
            'price' => '19.00',
        ]);

        $resp = $this->getJson('/api/bundles');
        $resp->assertStatus(200)
            ->assertJsonStructure(['status','data'])
            ->assertJsonPath('data.0.slug', 'starter-pack');

        $show = $this->getJson('/api/bundles/starter-pack');
        $show->assertStatus(200)
            ->assertJsonPath('data.slug', 'starter-pack')
            ->assertJsonPath('data.price', '19.00')
            ->assertJsonPath('data.number_of_courses', 4);
    }
}
