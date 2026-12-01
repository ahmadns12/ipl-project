<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegisterController extends Controller
{
    use RedirectsByRole;

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:150'],
            'email'         => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            // Admin tidak boleh mendaftar sendiri: hanya Buyer/Seller
            'peran'         => ['required', Rule::in([Role::Buyer->value, Role::Seller->value])],
            'nomor_telepon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'alamat'        => ['nullable', 'string', 'max:500'],
        ]);

        $user = User::create([
            'nama'          => $data['nama'],
            'email'         => $data['email'],
            'password_hash' => $data['password'],   // di-hash otomatis (cast "hashed")
            'peran'         => $data['peran'],
            'nomor_telepon' => $data['nomor_telepon'] ?? null,
            'alamat'        => $data['alamat'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->homeFor($user))->with('success', 'Registrasi berhasil. Selamat datang di ShopEase!');
    }
}