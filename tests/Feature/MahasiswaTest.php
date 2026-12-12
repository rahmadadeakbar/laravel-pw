<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_before_accessing_student_data(): void
    {
        $response = $this->get(route('mahasiswa.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_read_students_from_supabase(): void
    {
        $this->configureSupabase();
        Http::preventStrayRequests();
        Http::fake([
            'https://example.supabase.co/rest/v1/mahasiswa*' => Http::response([[
                'id' => 7,
                'nim' => '2026001',
                'nama' => 'Dina Rahma',
                'email' => 'dina@example.com',
                'jurusan' => 'Informatika',
            ]]),
        ]);

        $response = $this->actingAs(User::factory()->create())->get(route('mahasiswa.index'));

        $response->assertOk()->assertSee('Dina Rahma')->assertSee('2026001');
    }

    public function test_authenticated_user_can_create_a_student_in_supabase(): void
    {
        $this->configureSupabase();
        Http::preventStrayRequests();
        Http::fake([
            'https://example.supabase.co/rest/v1/mahasiswa' => Http::response([[
                'id' => 8,
                'nim' => '2026002',
                'nama' => 'Bima Adi',
                'email' => 'bima@example.com',
                'jurusan' => 'Sistem Informasi',
            ]], 201),
        ]);

        $response = $this->actingAs(User::factory()->create())->post(route('mahasiswa.store'), [
            'nim' => '2026002',
            'nama' => 'Bima Adi',
            'email' => 'bima@example.com',
            'jurusan' => 'Sistem Informasi',
        ]);

        $response->assertRedirect(route('mahasiswa.index'));
        Http::assertSent(fn (ClientRequest $request): bool => $request->method() === 'POST'
            && $request->hasHeader('apikey', 'service-role-test-key')
            && $request['nim'] === '2026002');
    }

    public function test_student_input_is_validated_before_calling_supabase(): void
    {
        $this->configureSupabase();
        Http::preventStrayRequests();
        Http::fake();

        $response = $this->actingAs(User::factory()->create())->post(route('mahasiswa.store'), []);

        $response->assertSessionHasErrors(['nim', 'nama', 'email', 'jurusan']);
        Http::assertNothingSent();
    }

    public function test_authenticated_user_can_update_and_delete_a_student_in_supabase(): void
    {
        $this->configureSupabase();
        Http::preventStrayRequests();
        Http::fake([
            'https://example.supabase.co/rest/v1/mahasiswa*' => Http::sequence()
                ->push([[
                    'id' => 9,
                    'nim' => '2026003',
                    'nama' => 'Citra Baru',
                    'email' => 'citra@example.com',
                    'jurusan' => 'Akuntansi',
                ]])
                ->push([[
                    'id' => 9,
                    'nim' => '2026003',
                    'nama' => 'Citra Baru',
                    'email' => 'citra@example.com',
                    'jurusan' => 'Akuntansi',
                ]], 200),
        ]);
        $user = User::factory()->create();

        $updateResponse = $this->actingAs($user)->put(route('mahasiswa.update', 9), [
            'nim' => '2026003',
            'nama' => 'Citra Baru',
            'email' => 'citra@example.com',
            'jurusan' => 'Akuntansi',
        ]);
        $deleteResponse = $this->delete(route('mahasiswa.destroy', 9));

        $updateResponse->assertRedirect(route('mahasiswa.index'));
        $deleteResponse->assertRedirect(route('mahasiswa.index'));
        Http::assertSent(fn (ClientRequest $request): bool => $request->method() === 'PATCH'
            && str_contains($request->url(), 'id=eq.9'));
        Http::assertSent(fn (ClientRequest $request): bool => $request->method() === 'DELETE'
            && str_contains($request->url(), 'id=eq.9'));
    }

    public function test_missing_student_update_and_delete_return_not_found(): void
    {
        $this->configureSupabase();
        Http::preventStrayRequests();
        Http::fake([
            'https://example.supabase.co/rest/v1/mahasiswa*' => Http::response([]),
        ]);
        $user = User::factory()->create();

        $updateResponse = $this->actingAs($user)->put(route('mahasiswa.update', 404), [
            'nim' => '2026404',
            'nama' => 'Data Tidak Ada',
            'email' => 'missing@example.com',
            'jurusan' => 'Informatika',
        ]);
        $deleteResponse = $this->delete(route('mahasiswa.destroy', 404));

        $updateResponse->assertNotFound();
        $deleteResponse->assertNotFound();
    }

    private function configureSupabase(): void
    {
        config()->set('services.supabase.url', 'https://example.supabase.co');
        config()->set('services.supabase.service_role_key', 'service-role-test-key');
    }
}
