<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FirebaseAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string', 'max:8192'],
        ]);
        $apiKey = config('services.firebase.api_key');

        if (! is_string($apiKey) || $apiKey === '') {
            throw new \LogicException('Firebase is not configured.');
        }

        $response = Http::acceptJson()
            ->asJson()
            ->timeout(10)
            ->post(
                'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key='.urlencode($apiKey),
                ['idToken' => $validated['id_token']],
            );

        if ($response->status() === 400) {
            throw ValidationException::withMessages([
                'id_token' => 'Token Google tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        $response->throw();
        $firebaseUser = $response->json('users.0');
        $providerInfo = is_array($firebaseUser) ? ($firebaseUser['providerUserInfo'] ?? []) : [];
        $hasGoogleProvider = is_array($providerInfo)
            && collect($providerInfo)->contains(
                fn (mixed $provider): bool => is_array($provider)
                    && ($provider['providerId'] ?? null) === 'google.com',
            );

        if (
            ! is_array($firebaseUser)
            || ! isset($firebaseUser['localId'], $firebaseUser['email'])
            || ! is_string($firebaseUser['localId'])
            || ! is_string($firebaseUser['email'])
            || ($firebaseUser['emailVerified'] ?? false) !== true
            || ! $hasGoogleProvider
        ) {
            throw ValidationException::withMessages([
                'id_token' => 'Akun Google tidak dapat diverifikasi.',
            ]);
        }

        $email = Str::lower($firebaseUser['email']);
        $user = User::query()->where('firebase_uid', $firebaseUser['localId'])->first()
            ?? User::query()->where('email', $email)->first();

        if ($user?->firebase_uid !== null && $user->firebase_uid !== $firebaseUser['localId']) {
            throw ValidationException::withMessages([
                'id_token' => 'Akun Google tidak dapat ditautkan ke email ini.',
            ]);
        }

        if ($user === null) {
            $displayName = $firebaseUser['displayName'] ?? null;
            $user = User::create([
                'name' => is_string($displayName) && $displayName !== ''
                    ? $displayName
                    : Str::before($email, '@'),
                'email' => $email,
                'password' => Str::random(64),
                'firebase_uid' => $firebaseUser['localId'],
                'email_verified_at' => now(),
            ]);
        } else {
            $user->fill([
                'firebase_uid' => $firebaseUser['localId'],
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('mahasiswa.index'));
    }
}
