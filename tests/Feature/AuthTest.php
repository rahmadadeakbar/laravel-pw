<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_and_starts_a_session(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Putri',
            'email' => 'ayu@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('mahasiswa.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ayu@example.com']);
    }

    public function test_local_login_authenticates_the_registered_user(): void
    {
        $user = User::factory()->create(['email' => 'ayu@example.com']);

        $response = $this->post(route('login.store'), [
            'email' => 'AYU@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('mahasiswa.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_an_existing_email_regardless_of_case(): void
    {
        User::factory()->create(['email' => 'ayu@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Putri',
            'email' => 'AYU@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_firebase_login_verifies_the_token_and_starts_a_session(): void
    {
        config()->set('services.firebase.api_key', 'firebase-test-key');
        Http::preventStrayRequests();
        Http::fake([
            'https://identitytoolkit.googleapis.com/v1/accounts:lookup*' => Http::response([
                'users' => [[
                    'localId' => 'firebase-user-123',
                    'email' => 'ayu@example.com',
                    'emailVerified' => true,
                    'displayName' => 'Ayu Putri',
                    'providerUserInfo' => [['providerId' => 'google.com']],
                ]],
            ]),
        ]);

        $response = $this->postJson(route('auth.firebase'), ['id_token' => 'valid-firebase-token']);

        $response->assertRedirect(route('mahasiswa.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'ayu@example.com',
            'firebase_uid' => 'firebase-user-123',
        ]);
    }

    public function test_firebase_login_rejects_an_invalid_token(): void
    {
        config()->set('services.firebase.api_key', 'firebase-test-key');
        Http::preventStrayRequests();
        Http::fake([
            'https://identitytoolkit.googleapis.com/v1/accounts:lookup*' => Http::response([
                'error' => ['message' => 'INVALID_ID_TOKEN'],
            ], 400),
        ]);

        $response = $this->postJson(route('auth.firebase'), ['id_token' => 'invalid-token']);

        $response->assertUnprocessable();
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_firebase_login_rejects_a_non_google_provider(): void
    {
        config()->set('services.firebase.api_key', 'firebase-test-key');
        Http::preventStrayRequests();
        Http::fake([
            'https://identitytoolkit.googleapis.com/v1/accounts:lookup*' => Http::response([
                'users' => [[
                    'localId' => 'firebase-user-123',
                    'email' => 'ayu@example.com',
                    'emailVerified' => true,
                    'providerUserInfo' => [['providerId' => 'password']],
                ]],
            ]),
        ]);

        $response = $this->postJson(route('auth.firebase'), ['id_token' => 'firebase-password-token']);

        $response->assertUnprocessable();
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
