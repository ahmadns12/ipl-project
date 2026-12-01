<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->q, fn ($q, $k) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$k}%")->orWhere('email', 'like', "%{$k}%")))
            ->when($request->peran, fn ($q, $p) => $q->where('peran', $p))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    // Aktifkan / nonaktifkan akun (SRS 2.3: Admin mengelola keaktifan akun)
    public function toggle(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Akun admin tidak dapat dinonaktifkan.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Akun ' . $user->nama . ($user->is_active ? ' diaktifkan.' : ' dinonaktifkan.'));
    }
}