<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesFilesAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    use HandlesFilesAndSlugs;

    public function edit(): View
    {
        $profile = CompanyProfile::current() ?? new CompanyProfile([
            'name' => config('company.name'),
        ]);

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'tagline'       => ['nullable', 'string', 'max:200'],
            'description'   => ['required', 'string', 'min:20', 'max:3000'],
            'vision'        => ['nullable', 'string', 'max:1000'],
            'mission'       => ['nullable', 'string', 'max:2000'],
            'address'       => ['required', 'string', 'max:255'],
            'whatsapp'      => ['required', 'string', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'email'         => ['required', 'email', 'max:150'],
            'hours'         => ['nullable', 'string', 'max:150'],
            'tiktok_handle' => ['nullable', 'string', 'max:60', 'regex:/^@?[A-Za-z0-9._]+$/'],
            'logo'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'whatsapp.regex'      => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda + atau - (9-20 karakter).',
            'tiktok_handle.regex' => 'Username TikTok hanya boleh berisi huruf, angka, titik, atau garis bawah.',
        ]);

        $profile = CompanyProfile::current() ?? new CompanyProfile();
        $oldLogo = $profile->logo;

        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeImage($request->file('logo'), 'logos');
        }

        $profile->fill($data)->save();

        // Hapus logo lama setelah data baru tersimpan.
        if ($request->hasFile('logo')) {
            $this->deleteImage($oldLogo);
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
