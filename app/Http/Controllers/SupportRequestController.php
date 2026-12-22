<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportRequestController extends Controller
{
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
