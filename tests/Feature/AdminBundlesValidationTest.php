<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBundlesValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_validation_errors_when_creating_bundle_missing_required_fields()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-bundle@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.bundles.store'), [
                // missing title (required)
                'price' => '9.99',
            ]);

        $response->assertSessionHasErrors(['title']);
    }

    public function test_admin_can_create_bundle_with_optional_fields_and_upload_image()
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin2',
            'email' => 'admin2-bundle@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $image = \Illuminate\Http\UploadedFile::fake()->create('bundle.jpg', 100);

        $response = $this->actingAs($admin)
            ->post(route('admin.bundles.store'), [
                'title' => 'Bundle with media',
                'description' => 'A nice bundle',
                'number_of_courses' => 3,
                'price' => '49.00',
                'expires_on' => now()->addDays(30)->toDateString(),
                'feature_image' => $image,
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('bundles', ['title' => 'Bundle with media', 'number_of_courses' => 3]);

        $bundle = \App\Models\Bundle::where('title', 'Bundle with media')->first();

        if (\Illuminate\Support\Facades\Schema::hasColumn('bundles', 'feature_image')) {
            \Illuminate\Support\Facades\Storage::disk('public')->assertExists($bundle->feature_image);
        }
    }
}
