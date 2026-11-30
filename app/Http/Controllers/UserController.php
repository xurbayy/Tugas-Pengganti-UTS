<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Kelola akun pengguna. Hanya admin yang boleh masuk ke sini,
 * pembatasannya dipasang di route lewat middleware role.
 */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->value();

        return view('user.index', [
            'users' => User::when($cari, fn ($q) => $q->where('name', 'like', "%{$cari}%")
                ->orWhere('email', 'like', "%{$cari}%"))
                ->orderBy('name')
                ->paginate(5)
                ->withQueryString(),
            'cari' => $cari,
        ]);
    }

    public function create(): View
    {
        return view('user.form', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validasi($request));

        return redirect()->route('user.index')->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('user.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validasi($request, $user);

        // Password dikosongkan berarti tidak diubah.
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('sukses', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('gagal', 'Akun yang sedang dipakai tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('sukses', 'Akun berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,'.($user?->id ?? 'NULL')],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PETUGAS])],
        ]);
    }
}
