<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateShowroomSettingRequest;
use App\Models\ShowroomSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShowroomSettingController extends Controller
{
    public function edit(): View
    {
        $setting = ShowroomSetting::firstOrCreate([], [
            'nama_showroom' => 'Andara Motor',
            'no_whatsapp' => ShowroomSetting::DEFAULT_WA,
            'alamat' => ShowroomSetting::DEFAULT_ADDRESS,
            'jam_operasional' => ShowroomSetting::DEFAULT_HOURS,
            'template_pesan_wa' => 'Halo Andara Motor, saya tertarik dengan motor :nama (:tahun) dengan harga :harga. Apakah unit masih tersedia?',
        ]);

        return view('admin.settings.edit', [
            'setting' => $setting,
        ]);
    }

    public function update(UpdateShowroomSettingRequest $request): RedirectResponse
    {
        $setting = ShowroomSetting::firstOrCreate([]);
        $setting->update($request->validated());

        return back()->with('status', 'Pengaturan showroom berhasil disimpan.');
    }
}
