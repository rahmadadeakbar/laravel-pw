<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use LogicException;
use UnexpectedValueException;

class SupabaseMahasiswaService
{
    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return $this->records(
            $this->request()->get('/rest/v1/mahasiswa', [
                'select' => '*',
                'order' => 'created_at.desc',
            ]),
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->records(
            $this->request()->get('/rest/v1/mahasiswa', [
                'select' => '*',
                'id' => "eq.$id",
                'limit' => 1,
            ]),
        )[0] ?? null;
    }

    /**
     * @param  array{nim: string, nama: string, email: string, jurusan: string}  $data
     * @return array<string, mixed>
     */
    public function create(array $data): array
    {
        return $this->singleRecord(
            $this->request()
                ->withHeader('Prefer', 'return=representation')
                ->post('/rest/v1/mahasiswa', $data),
        );
    }

    /**
     * @param  array{nim: string, nama: string, email: string, jurusan: string}  $data
     * @return array<string, mixed>|null
     */
    public function update(int $id, array $data): ?array
    {
        $records = $this->records(
            $this->request()
                ->withHeader('Prefer', 'return=representation')
                ->patch("/rest/v1/mahasiswa?id=eq.$id", $data),
        );

        return $records[0] ?? null;
    }

    public function delete(int $id): bool
    {
        $records = $this->records(
            $this->request()
                ->withHeader('Prefer', 'return=representation')
                ->delete("/rest/v1/mahasiswa?id=eq.$id"),
        );

        return isset($records[0]);
    }

    private function request(): PendingRequest
    {
        $url = config('services.supabase.url');
        $key = config('services.supabase.service_role_key');

        if (! is_string($url) || trim($url) === '' || ! is_string($key) || $key === '') {
            throw new LogicException('Supabase is not configured.');
        }

        return Http::baseUrl(rtrim($url, '/'))
            ->acceptJson()
            ->asJson()
            ->timeout(10)
            ->withHeaders([
                'apikey' => $key,
                'Authorization' => "Bearer $key",
            ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function records(Response $response): array
    {
        $records = $response->throw()->json();

        if (! is_array($records) || ! array_is_list($records)) {
            throw new UnexpectedValueException('Supabase returned an invalid mahasiswa response.');
        }

        foreach ($records as $record) {
            if (! is_array($record)) {
                throw new UnexpectedValueException('Supabase returned an invalid mahasiswa record.');
            }
        }

        return $records;
    }

    /**
     * @return array<string, mixed>
     */
    private function singleRecord(Response $response): array
    {
        $records = $this->records($response);

        if (! isset($records[0])) {
            throw new UnexpectedValueException('Supabase did not return the saved mahasiswa record.');
        }

        return $records[0];
    }
}
