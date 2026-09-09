<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    /** Admin CMS pages must NOT be reachable without logging in. */
    public function test_guest_is_redirected_from_admin_pages(): void
    {
        foreach ([
            '/dashboard',
            '/manage-projects',
            '/manage-contact',
            '/manage-about',
            '/manage-enquiries',
            '/manage-job-applications',
            '/change-password',
        ] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    /** The password-change endpoint must reject unauthenticated requests. */
    public function test_guest_cannot_change_password(): void
    {
        $victim = User::factory()->create(['email' => 'victim@example.com']);
        $originalHash = $victim->password;

        $this->post('/update-password', [
            'email'                 => 'victim@example.com',
            'password'              => 'hacked-password-123',
            'password_confirmation' => 'hacked-password-123',
        ])->assertRedirect('/login');

        // Password must be unchanged.
        $this->assertSame($originalHash, $victim->fresh()->password);
    }

    /** A logged-in admin may only change their OWN password, not someone else's. */
    public function test_admin_cannot_change_another_users_password(): void
    {
        $me    = User::factory()->create(['email' => 'me@example.com']);
        $other = User::factory()->create(['email' => 'other@example.com']);
        $otherHash = $other->password;

        $this->actingAs($me)->post('/update-password', [
            'email'                 => 'other@example.com',
            'password'              => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasErrors('email');

        $this->assertSame($otherHash, $other->fresh()->password);
    }

    /** A logged-in admin CAN change their own password. */
    public function test_admin_can_change_own_password(): void
    {
        $me = User::factory()->create(['email' => 'me@example.com']);
        $oldHash = $me->password;

        $this->actingAs($me)->post('/update-password', [
            'email'                 => 'me@example.com',
            'password'              => 'brand-new-password-123',
            'password_confirmation' => 'brand-new-password-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertNotSame($oldHash, $me->fresh()->password);
    }
}
