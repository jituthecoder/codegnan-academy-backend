<?php

namespace Tests\Feature;

use App\Models\Test;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTestsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_manage_tests()
    {
        $admin = User::create(['name'=>'Admin','email'=>'admin2@example.test','password'=>bcrypt('password'),'role'=>'admin']);

        Storage::fake('public');

        $resp = $this->actingAs($admin)->post(route('admin.tests.store'), [
            'title' => 'Sample test',
            'marks' => 50,
            'minutes' => 30,
            'questions_count' => 60,
            'test_number' => 2,
            'attempts_allowed' => 2,
            'feature_image' => UploadedFile::fake()->create('feature.png', 100, 'image/png'),
        ]);

        $resp->assertRedirect(route('admin.tests.index'));
        $this->assertDatabaseHas('tests', ['title' => 'Sample test', 'marks' => 50]);

        $test = Test::where('title', 'Sample test')->first();
        $this->assertEquals(60, $test->questions_count);
        $this->assertNull($test->questions, 'questions should remain null when only questions_count is provided');

        // assert image stored
        $this->assertNotNull($test->feature_image);
        Storage::disk('public')->assertExists($test->feature_image);
        $this->assertStringContainsString('storage/tests/', $test->feature_image_url ?? ('storage/' . $test->feature_image));

        $this->actingAs($admin)->put(route('admin.tests.update', $test), [
            'title' => 'Sample test v2',
            'marks' => 60,
            'minutes' => 40,
            'questions_count' => 2,
            'test_number' => 3,
            'attempts_allowed' => 1,
        ])->assertRedirect(route('admin.tests.index'));

        $this->assertDatabaseHas('tests', ['title' => 'Sample test v2', 'marks' => 60]);
        $test->refresh();
        $this->assertEquals(2, $test->questions_count);
        $this->assertNull($test->questions, 'questions should remain null after updating questions_count only');
    }

    public function test_validation_and_authorization_for_tests()
    {
        $admin = User::create(['name'=>'Admin','email'=>'admin3@example.test','password'=>bcrypt('password'),'role'=>'admin']);
        $user = User::create(['name'=>'User','email'=>'user@example.test','password'=>bcrypt('password'),'role'=>'student']);

        $this->actingAs($admin)
            ->post(route('admin.tests.store'), [
                'title' => 'T',
                'marks' => -1,
                'minutes' => -5,
            ])
            ->assertSessionHasErrors(['marks','minutes']);

        // questions_count must be >= 1
        $this->actingAs($admin)
            ->post(route('admin.tests.store'), [
                'title' => 'T2',
                'marks' => 10,
                'minutes' => 10,
                'questions_count' => 0,
            ])
            ->assertSessionHasErrors(['questions_count']);

        // questions_count max boundary (1000)
        $this->actingAs($admin)
            ->post(route('admin.tests.store'), [
                'title' => 'T3',
                'marks' => 10,
                'minutes' => 10,
                'questions_count' => 1001,
            ])
            ->assertSessionHasErrors(['questions_count']);

        $this->actingAs($user)
            ->get(route('admin.tests.index'))
            ->assertStatus(403);
    }
}
