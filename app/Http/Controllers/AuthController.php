<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm(?string $role = null)
    {
        $labels = [
            'administrator' => 'Administrator',
            'operator_logistik' => 'Operator Logistik',
            'pelanggan' => 'Customer',
        ];

        if ($role === 'pelanggan') {
            return view('auth.customer-login');
        }

        return view('auth.login', [
            'expectedRole' => $role,
            'roleLabel' => $role ? ($labels[$role] ?? 'CargoTrace') : 'CargoTrace',
        ]);
    }

    public function login(Request $request)
    {
        return $this->authenticate($request, null);
    }

    public function loginAdministrator(Request $request)
    {
        return $this->authenticate($request, 'administrator');
    }

    public function loginOperator(Request $request)
    {
        return $this->authenticate($request, 'operator_logistik');
    }

    public function loginCustomer(Request $request)
    {
        return $this->authenticate($request, 'pelanggan');
    }

    private function authenticate(Request $request, ?string $expectedRole)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ])->onlyInput('email');
        }

        $user = Auth::user();
        $allowedRoles = ['administrator', 'operator_logistik', 'pelanggan'];

        if (!in_array($user->peran, $allowedRoles, true) ||
            ($expectedRole !== null && $user->peran !== $expectedRole)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => $expectedRole
                    ? 'Akun ini tidak terdaftar sebagai '.$this->roleName($expectedRole).'.'
                    : 'Peran akun tidak memiliki akses.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return match ($user->peran) {
            'pelanggan' => redirect()->route('customer.dashboard'),
            'administrator' => redirect()->route('dashboard'),
            'operator_logistik' => redirect()->route('operator.dashboard'),
            default => redirect()->route('login'),
        };
    }

    private function roleName(string $role): string
    {
        return [
            'administrator' => 'Administrator',
            'operator_logistik' => 'Operator Logistik',
            'pelanggan' => 'Customer',
        ][$role] ?? 'pengguna';
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
