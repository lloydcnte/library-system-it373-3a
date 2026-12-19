<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
    }

    public function test_user_can_view_and_update_profile_but_not_role(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'name' => 'Old', 'email' => 'old@example.com']);

        $this->actingAs($user)->get(route('profile.edit'))->assertOk()->assertSee('old@example.com');

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'New Name', 'email' => 'new@example.com', 'role' => 'staff',
        ])->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertSame('admin', $user->role);
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), ['name' => 'X', 'email' => 'taken@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => 'oldpass123']);
        $payload = ['name' => $user->name, 'email' => $user->email,
            'password' => 'newpass123', 'password_confirmation' => 'newpass123'];

        $this->actingAs($user)->put(route('profile.update'), $payload)
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put(route('profile.update'), $payload + ['current_password' => 'oldpass123'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }
}
