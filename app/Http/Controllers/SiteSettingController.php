<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^\+?[0-9]{7,15}$/',
            ],
            'telegram_username' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^(@?[A-Za-z0-9_]{5,32}|https:\/\/t\.me\/[A-Za-z0-9_]{5,32})$/',
            ],
            'support_email' => ['nullable', 'email:rfc', 'max:150'],
        ]);

        SiteSetting::current()->update([
            'whatsapp_number' => $validated['whatsapp_number'] ?: null,
            'telegram_username' => $validated['telegram_username'] ?: null,
            'support_email' => $validated['support_email'] ?: null,
        ]);

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Contact links updated.');
    }
}
