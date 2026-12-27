<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly GamificationService $gamificationService
    ) {}

    public function showLogin(): View
    {
        return view('pages.auth.login', $this->seoMeta(
            'Masuk Akun Pejuang CPNS | GoCPNS',
            'Masuk ke akun GoCPNS untuk menyimpan progres XP, pangkat ASN, streak harian, dan riwayat Tryout CAT BKN Anda.',
            route('login'),
            'website',
            'noindex, nofollow'
        ));
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $remember = (bool) ($validated['remember'] ?? false);

        if (! Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']], $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();
        $guestTokenHash = $request->attributes->get('guest_token_hash');
        $claimedCount = $this->gamificationService->claimGuestAttempts(
            $user,
            is_string($guestTokenHash) ? $guestTokenHash : null
        );

        $message = $claimedCount > 0
            ? "Selamat datang kembali! {$claimedCount} riwayat latihan tamu berhasil digabungkan ke akun Anda."
            : 'Selamat datang kembali di GoCPNS!';

        return redirect()->intended(route('profile'))->with('success', $message);
    }

    public function showRegister(): View
    {
        return view('pages.auth.register', $this->seoMeta(
            'Daftar Akun Gratis Pejuang CPNS | GoCPNS',
            'Buat akun GoCPNS gratis untuk mengklaim XP latihan, masuk Leaderboard Nasional, dan memantau kelulusan Passing Grade BKN.',
            route('register'),
            'website',
            'noindex, nofollow'
        ));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'xp' => 0,
            'level' => 1,
            'rank_title' => 'Calon Pejuang',
            'current_streak' => 0,
            'longest_streak' => 0,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $guestTokenHash = $request->attributes->get('guest_token_hash');
        $claimedCount = $this->gamificationService->claimGuestAttempts(
            $user,
            is_string($guestTokenHash) ? $guestTokenHash : null
        );

        $message = $claimedCount > 0
            ? "Akun berhasil dibuat dan {$claimedCount} sesi latihan tamu otomatis tersimpan!"
            : 'Akun Pejuang CPNS berhasil dibuat. Selamat berlatih!';

        return redirect()->route('profile')->with('success', $message);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda telah keluar dari akun GoCPNS.');
    }
}
