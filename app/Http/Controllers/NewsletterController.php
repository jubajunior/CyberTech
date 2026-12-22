<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:150'],
        ]);

        $email = strtolower(trim($validated['email']));
        $subscriber = NewsletterSubscriber::where('email', $email)->first();

        if ($subscriber) {
            if ($subscriber->unsubscribed_at) {
                $subscriber->update([
                    'unsubscribed_at' => null,
                    'subscribed_at' => now(),
                ]);
            }

            return back()->with('newsletter_status', 'You are already subscribed.');
        }

        NewsletterSubscriber::create([
            'email' => $email,
            'subscribed_at' => now(),
        ]);

        return back()->with('newsletter_status', 'Thanks! You have been subscribed.');
    }

    public function adminIndex(): View
    {
        return view('admin.newsletters.index', [
            'subscribers' => NewsletterSubscriber::latest()->paginate(30),
        ]);
    }

    public function export()
    {
        $emails = NewsletterSubscriber::whereNull('unsubscribed_at')
            ->orderBy('email')
            ->pluck('email');

        $csv = "email\n".$emails->map(fn (string $email) => '"'.str_replace('"', '""', $email).'"')->implode("\n");

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="newsletter-subscribers.csv"',
        ]);
    }
}
