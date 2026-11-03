<?php

namespace App\Http\Controllers;

use App\Models\Ukm;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang kembali, '.$user->name.'!');
        }

        return back()->withErrors([
            'email' => 'Kombinasi email dan kata sandi tidak cocok.',
        ])->onlyInput('email');
    }

    /**
     * Convenience demo login for quick evaluation.
     */
    public function quickLogin(string $role, ?string $identifier = null): RedirectResponse
    {
        $user = null;

        if ($identifier) {
            $user = User::where('email', $identifier)
                ->orWhere('nip_nim', $identifier)
                ->orWhere('id', $identifier)
                ->first();

            if (! $user && in_array($role, ['mahasiswa', 'ketua'])) {
                $ukm = Ukm::where('slug', $identifier)->orWhere('id', $identifier)->first();
                if ($ukm && $ukm->leader) {
                    $user = $ukm->leader;
                }
            }
        }

        if (! $user) {
            $dbRole = match ($role) {
                'katim', User::ROLE_KATIM => User::ROLE_KATIM,
                'wr3', User::ROLE_WR3 => User::ROLE_WR3,
                'bendahara', User::ROLE_BENDAHARA => User::ROLE_BENDAHARA,
                'operator', User::ROLE_OPERATOR => User::ROLE_OPERATOR,
                'dosen', 'pembina', User::ROLE_DOSEN, User::ROLE_PEMBINA => User::ROLE_DOSEN,
                'mahasiswa', User::ROLE_MAHASISWA => User::ROLE_MAHASISWA,
                'admin', User::ROLE_ADMIN => User::ROLE_ADMIN,
                default => $role,
            };

            $targetEmail = match ($role) {
                'admin' => 'admin@ukm.ac.id',
                'operator' => 'operator@ukm.ac.id',
                'bendahara' => 'bendahara@ukm.ac.id',
                'katim' => 'katim@ukm.ac.id',
                'wr3' => 'wr3@ukm.ac.id',
                'dosen', 'pembina' => 'dosen@ukm.ac.id',
                'mahasiswa' => 'mahasiswa@ukm.ac.id',
                default => null,
            };

            if ($targetEmail) {
                $user = User::where('email', $targetEmail)->first();
            }

            if (! $user) {
                if ($role === 'ketua') {
                    $user = User::whereHas('ukmAsLeader')->first()
                        ?? User::where('role', User::ROLE_MAHASISWA)->first();
                } else {
                    $user = User::where('role', $dbRole)->first();
                }
            }
        }

        if (! $user) {
            return redirect()->route('login')->with('error', 'Akun pengguna tidak ditemukan.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        $info = $user->ukmAsLeader ? " ({$user->ukmAsLeader->name})" : '';

        $targetRoute = match ($user->role) {
            User::ROLE_ADMIN,
            User::ROLE_OPERATOR,
            User::ROLE_BENDAHARA,
            User::ROLE_KATIM,
            User::ROLE_WR3 => 'admin.dashboard',
            User::ROLE_DOSEN, User::ROLE_PEMBINA => 'dosen.dashboard',
            default => 'mahasiswa.dashboard',
        };

        return redirect()->route($targetRoute)
            ->with('success', 'Masuk sebagai '.$user->name.' ('.strtoupper($user->role).')'.$info);
    }

    /**
     * Display dedicated Roles & Accounts Overview Page (Clean White Theme).
     */
    public function rolesPage(Request $request): View
    {
        $roleFilter = $request->query('role');
        $query = User::with(['ukmAsLeader', 'ukmsAsAdvisor', 'advisedUkms']);

        if ($roleFilter) {
            if ($roleFilter === 'staff') {
                $query->whereIn('role', [
                    User::ROLE_ADMIN,
                    User::ROLE_OPERATOR,
                    User::ROLE_BENDAHARA,
                    User::ROLE_KATIM,
                    User::ROLE_WR3,
                ]);
            } elseif ($roleFilter === 'dosen') {
                $query->whereIn('role', [User::ROLE_DOSEN, User::ROLE_PEMBINA]);
            } else {
                $query->where('role', $roleFilter);
            }
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nip_nim', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(12)->withQueryString();

        $stats = [
            'total' => User::count(),
            'mahasiswa' => User::where('role', User::ROLE_MAHASISWA)->count(),
            'dosen' => User::whereIn('role', [User::ROLE_DOSEN, User::ROLE_PEMBINA])->count(),
            'admin' => User::where('role', User::ROLE_ADMIN)->count(),
            'operator' => User::where('role', User::ROLE_OPERATOR)->count(),
            'katim' => User::where('role', User::ROLE_KATIM)->count(),
            'bendahara' => User::where('role', User::ROLE_BENDAHARA)->count(),
            'wr3' => User::where('role', User::ROLE_WR3)->count(),
        ];

        return view('roles.index', compact('users', 'stats', 'roleFilter'));
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Redirect user to their respective dashboard based on role.
     */
    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            User::ROLE_ADMIN,
            User::ROLE_OPERATOR,
            User::ROLE_BENDAHARA,
            User::ROLE_KATIM,
            User::ROLE_WR3 => redirect()->intended(route('admin.dashboard')),
            User::ROLE_DOSEN, User::ROLE_PEMBINA => redirect()->intended(route('dosen.dashboard')),
            default => redirect()->intended(route('mahasiswa.dashboard')),
        };
    }
}
