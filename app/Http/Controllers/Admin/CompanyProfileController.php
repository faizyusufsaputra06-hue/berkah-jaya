<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

/**
 * Profil Perusahaan: satu data profil yang bisa dibuat, dilihat, diubah, dan dihapus.
 * Jika dihapus, website publik otomatis memakai data cadangan (CompanyProfile::defaults()).
 */
class CompanyProfileController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_usaha' => ['required', 'string', 'max:150'],
            'tagline'    => ['nullable', 'string', 'max:255'],
            'deskripsi'  => ['required', 'string', 'min:20'],
            'visi'       => ['required', 'string', 'max:1000'],
            'misi'       => ['required', 'string', 'max:1000'],
            'alamat'     => ['required', 'string', 'max:255'],
            'telepon'    => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'whatsapp'   => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'email'      => ['required', 'email', 'max:150'],
            'jam_buka'   => ['required', 'string', 'max:100'],
            'maps_url'   => ['nullable', 'url', 'max:1000'],
        ];
    }

    public function show()
    {
        $profile = CompanyProfile::query()->first();

        return view('admin.profile.show', compact('profile'));
    }

    public function create()
    {
        if (CompanyProfile::query()->exists()) {
            return redirect()->route('admin.profil.edit');
        }

        return view('admin.profile.form', [
            'profile' => new CompanyProfile(CompanyProfile::defaults()),
            'isNew'   => true,
        ]);
    }

    public function store(Request $request)
    {
        if (CompanyProfile::query()->exists()) {
            return redirect()->route('admin.profil.edit');
        }

        CompanyProfile::create($request->validate($this->rules()));
        CompanyProfile::forgetCache();

        return redirect()->route('admin.profil.show')
            ->with('success', 'Profil perusahaan berhasil dibuat.');
    }

    public function edit()
    {
        $profile = CompanyProfile::query()->first();

        if (! $profile) {
            return redirect()->route('admin.profil.create');
        }

        return view('admin.profile.form', ['profile' => $profile, 'isNew' => false]);
    }

    public function update(Request $request)
    {
        $profile = CompanyProfile::query()->firstOrFail();
        $profile->update($request->validate($this->rules()));
        CompanyProfile::forgetCache();

        return redirect()->route('admin.profil.show')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy()
    {
        CompanyProfile::query()->delete();
        CompanyProfile::forgetCache();

        return redirect()->route('admin.profil.show')
            ->with('success', 'Profil perusahaan dihapus. Website memakai data bawaan sampai profil dibuat kembali.');
    }
}
