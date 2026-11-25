<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\GoogleDriveConnection;
use App\Models\User;
use Google\Service\Drive;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function showGoogleDriveSettings(): View
    {
        return view('google-drive.settings', [
            'connection' => GoogleDriveConnection::query()->first(),
        ]);
    }

    public function redirectToGoogleDrive(Request $request): RedirectResponse
    {
        $request->session()->put('google_drive_connection_flow', true);

        return Socialite::driver('google')
            ->scopes([Drive::DRIVE_FILE])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent select_account',
                'include_granted_scopes' => 'true',
            ])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $connectingDrive = (bool) $request->session()->pull('google_drive_connection_flow', false);

        if (! $connectingDrive && $request->user() !== null) {
            return redirect()->route('dashboard');
        }

        try {
            /** @var \Laravel\Socialite\Two\User $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
            if ($connectingDrive && $request->user()?->hasRole(Role::KetuaDls)) {
                return redirect()->route('google-drive.settings')->withErrors([
                    'google_drive' => 'Izin Google Drive belum diberikan. Silakan coba hubungkan kembali.',
                ]);
            }

            return redirect()->route('login')->withErrors([
                'google' => 'Login Google gagal. Silakan coba lagi.',
            ]);
        }

        if ($connectingDrive) {
            return $this->storeGoogleDriveConnection($request, $googleUser);
        }

        $email = mb_strtolower((string) $googleUser->getEmail());
        $user = User::where('email', $email)->first();

        if ($user === null || $user->role === null || ($user->role === Role::TimNaskah && $user->team_id === null)) {
            return redirect()->route('login')->withErrors([
                'google' => 'Akun Google Anda belum terdaftar atau belum memiliki akses di Grobook. Hubungi Ketua Tim atau Petugas DLS.',
            ]);
        }

        $user->update([
            'google_id' => $googleUser->getId(),
            'name' => $googleUser->getName() ?? $user->name,
            'avatar' => $googleUser->getAvatar(),
            'email_verified_at' => $user->email_verified_at ?? now(),
        ]);

        Auth::login($user, remember: true);

        return redirect()->intended(route('dashboard'));
    }

    private function storeGoogleDriveConnection(Request $request, \Laravel\Socialite\Two\User $googleUser): RedirectResponse
    {
        if (! $request->user()?->hasRole(Role::KetuaDls)) {
            return redirect()->route('login')->withErrors([
                'google' => 'Sesi pengelola berakhir. Silakan login kembali sebelum menghubungkan Google Drive.',
            ]);
        }

        $connection = GoogleDriveConnection::query()->first();
        $googleId = (string) $googleUser->getId();

        if ($connection !== null && $connection->google_id !== $googleId) {
            return redirect()->route('google-drive.settings')->withErrors([
                'google_drive' => 'Drive Grobook sudah terhubung ke akun lain. Gunakan akun Gmail yang sama agar file lama tetap bisa diakses.',
            ]);
        }

        $refreshToken = $googleUser->refreshToken ?: $connection?->refresh_token;

        if (! is_string($refreshToken) || $refreshToken === '') {
            return redirect()->route('google-drive.settings')->withErrors([
                'google_drive' => 'Google tidak memberikan izin akses offline. Hubungkan ulang dan setujui akses Google Drive.',
            ]);
        }

        $connection ??= new GoogleDriveConnection(['id' => 1]);
        $connection->forceFill([
            'id' => 1,
            'google_id' => $googleId,
            'email' => mb_strtolower((string) $googleUser->getEmail()),
            'refresh_token' => $refreshToken,
        ])->save();

        return redirect()->route('google-drive.settings')->with('success', 'Google Drive berhasil dihubungkan untuk penyimpanan Grobook.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
