<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
        $response->assertSee('Login');
        $response->assertSee('#EAA75D');
        $response->assertSee('#4E878C');
        $response->assertSee('#FBE6CD');
        $response->assertSee('#0D191B');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Penghuni Uji',
            'email' => 'penghuni@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'tenant',
        ]);

        $response = $this->post('/login', [
            'email' => 'penghuni@kostay.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('tenant.dashboard'));
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::create([
            'name' => 'Penghuni Uji',
            'email' => 'penghuni@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'tenant',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'penghuni@kostay.com',
            'password' => 'salah-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
