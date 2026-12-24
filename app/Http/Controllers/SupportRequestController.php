<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\SupportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportRequestController extends Controller
{
    public function contact(): View
    {
        $settings = SiteSetting::current();
        $whatsappNumber = preg_replace('/\D/', '', (string) $settings->whatsapp_number);
        $telegramUsername = preg_replace('/^@/', '', (string) $settings->telegram_username);
        $telegramUsername = preg_replace('#^https://t\.me/#', '', $telegramUsername);

        return view('support.contact', [
            'whatsappUrl' => $whatsappNumber !== '' ? "https://wa.me/{$whatsappNumber}" : null,
            'telegramUrl' => $telegramUsername !== '' ? "https://t.me/{$telegramUsername}" : null,
            'supportEmail' => $settings->support_email,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        SupportRequest::create([
            ...$validated,
            'user_id' => $request->user()?->id,
        ]);

        return back()->with('status', 'Your support request has been received.');
    }

    public function adminIndex(): View
    {
        return view('admin.support.index', [
            'requests' => SupportRequest::latest()->paginate(20),
        ]);
    }
}
