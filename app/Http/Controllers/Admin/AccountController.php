<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Pengelolaan akun administrator yang sedang login (ubah nama, email, dan password).
 */
class AccountController extends Controller
{
    private function currentAdmin(Request $request): User
    {
        return $request->attributes->get('admin')
            ?? User::findOrFail($request->session()->get('admin_id'));
    }

    public function edit(Request $request)
    {
        return view('admin.account.edit', [
            'admin' => $this->currentAdmin($request),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $admin = $this->currentAdmin($request);

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($admin->id)],
        ]);

        $admin->update($data);

        return redirect()->route('admin.akun.edit')
            ->with('success', 'Nama dan email admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $admin = $this->currentAdmin($request);

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], $admin->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $admin->update([
            'password' => Hash::make($data['password']),
        ]);

        $request->session()->regenerate();

        return redirect()->route('admin.akun.edit')
            ->with('success', 'Password admin berhasil diperbarui.');
    }
}
