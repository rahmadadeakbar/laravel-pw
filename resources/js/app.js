import { initializeApp } from 'firebase/app';
import { getAuth, GoogleAuthProvider, signInWithPopup } from 'firebase/auth';

const firebaseLoginButton = document.querySelector('[data-firebase-login]');

if (firebaseLoginButton) {
    firebaseLoginButton.addEventListener('click', async () => {
        const errorElement = document.querySelector('[data-firebase-error]');
        const button = firebaseLoginButton;
        const firebaseConfig = {
            apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
            authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN,
            projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID,
            appId: import.meta.env.VITE_FIREBASE_APP_ID,
            messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID,
        };

        button.disabled = true;
        errorElement.textContent = '';

        try {
            if (Object.values(firebaseConfig).some((value) => !value)) {
                throw new Error('Konfigurasi Firebase belum lengkap.');
            }

            const firebaseApp = initializeApp(firebaseConfig);
            const result = await signInWithPopup(getAuth(firebaseApp), new GoogleAuthProvider());
            const idToken = await result.user.getIdToken();
            const response = await fetch(button.dataset.firebaseLoginUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ id_token: idToken }),
            });

            if (!response.ok) {
                const payload = await response.json();
                throw new Error(payload.errors?.id_token?.[0] ?? payload.message ?? 'Login Google gagal.');
            }

            window.location.assign(response.url);
        } catch (error) {
            errorElement.textContent = error.message || 'Login Google gagal. Silakan coba kembali.';
        } finally {
            button.disabled = false;
        }
    });
}
