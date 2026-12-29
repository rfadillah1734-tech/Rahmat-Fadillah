<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminSiteSettingController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        return view('admin.settings.edit', [
            'sambutan' => (string) $settings->get('sambutan', ''),
            'visi' => (string) $settings->get('visi', ''),
            'misi' => (string) $settings->get('misi', ''),
        ]);
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (['sambutan', 'visi', 'misi'] as $key) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key]],
            );
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Sambutan rektor dan visi-misi berhasil diperbarui.');
    }
}
