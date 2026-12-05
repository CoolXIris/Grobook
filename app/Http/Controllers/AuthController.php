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
        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google');

        return $driver
            ->scopes(['https://www.googleapis.com/auth/drive.file'])
            ->with(['access_type' => 'offline'])
            ->redirect();
    }

    public function showGoogleDriveSettings(): View
    {
        $defaultKetuaDls = User::withAssignedRole(Role::KetuaDls)
            ->where(function ($query) {
                $query->whereNotNull('google_refresh_token')
                    ->orWhereNotNull('google_access_token');
            })
            ->orderByRaw('CASE WHEN google_refresh_token IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('id')
            ->first();

        return view('google-drive.settings', [
            'connection' => GoogleDriveConnection::query()->first(),
            'defaultKetuaDls' => $defaultKetuaDls,
        ]);
    }

    public function resetGoogleDriveConnection(): RedirectResponse
    {
        GoogleDriveConnection::query()->delete();

        return redirect()->route('google-drive.settings')->with('success', 'Pengaturan akun Google Drive khusus dihapus. Penyimpanan kembali menggunakan default akun Google Ketua DLS.');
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

        if ($user === null || $user->assignedRoles() === []) {
            return redirect()->route('login')->withErrors([
                'google' => 'Akun Google Anda belum terdaftar atau belum memiliki akses di Grobook. Hubungi Ketua Tim atau Petugas DLS.',
            ]);
        }

        // If user only has TimNaskah role and has no team, block login
        $nonTeamRoles = array_filter($user->assignedRoles(), fn (Role $r) => $r !== Role::TimNaskah);
        if ($user->team_id === null && $nonTeamRoles === []) {
            return redirect()->route('login')->withErrors([
                'google' => 'Akun Google Anda belum terdaftar di sebuah tim. Hubungi Ketua Tim atau Petugas DLS.',
            ]);
        }

        // If current active role is TimNaskah without a team, switch active role to one of their non-team roles
        $activeRole = $user->role;
        if ($activeRole === Role::TimNaskah && $user->team_id === null && $nonTeamRoles !== []) {
            $activeRole = array_values($nonTeamRoles)[0];
        }

        $accessToken = property_exists($googleUser, 'token') ? $googleUser->token : null;
        $refreshToken = property_exists($googleUser, 'refreshToken') ? $googleUser->refreshToken : null;
        $expiresIn = property_exists($googleUser, 'expiresIn') ? $googleUser->expiresIn : null;

        $user->update([
            'role' => $activeRole,
            'google_id' => $googleUser->getId(),
            'google_access_token' => $accessToken ?? $user->google_access_token,
            'google_refresh_token' => $refreshToken ?? $user->google_refresh_token,
            'google_token_expires_at' => $expiresIn ? now()->addSeconds((int) $expiresIn) : $user->google_token_expires_at,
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

        $refreshToken = $googleUser->refreshToken ?: ($connection?->google_id === $googleId ? $connection->refresh_token : null);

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
