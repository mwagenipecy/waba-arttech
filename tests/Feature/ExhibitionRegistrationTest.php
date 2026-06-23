<?php

namespace Tests\Feature;

use App\Models\PhotographerRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExhibitionRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_photographer_can_register(): void
    {
        Storage::fake('public');

        $response = $this->post(route('registration.store'), [
            'name' => 'Asha Juma',
            'gender' => 'female',
            'dob' => '1996-03-12',
            'phone' => '+255712345678',
            'email' => 'asha@example.com',
            'nationality' => 'Tanzanian',
            'has_id' => '1',
            'id_number' => '19960312-00123',
            'experience' => '4-6',
            'camera' => 'Canon EOS R6',
            'professional_status' => 'professional',
            'specialties' => ['culture', 'wildlife'],
            'prior_exhibition' => '0',
            'motivation' => 'I want to showcase my work at this exhibition in Zanzibar.',
            'photos' => array_fill(0, 6, UploadedFile::fake()->image('photo.jpg')),
            'consent' => '1',
        ]);

        $response->assertRedirect(route('registration.success'));
        $this->assertDatabaseHas('photographer_registrations', ['email' => 'asha@example.com']);
        $this->assertSame(6, PhotographerRegistration::first()->photos()->count());
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_non_admin_cannot_access_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }
}
