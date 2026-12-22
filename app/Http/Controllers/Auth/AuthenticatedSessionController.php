<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->dashboardRedirect(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->dashboardRedirect(Auth::user()->role);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।'),
            ]);
        }

        $request->session()->regenerate();

        if ($request->user()->role === UserRole::Customer
            && $request->session()->has('cart.add_after_login')) {
            $pending = $request->session()->pull('cart.add_after_login');

            if (is_array($pending)) {
                $product = Product::find($pending['product_id'] ?? null);
                $quantity = min(99, max(1, (int) ($pending['quantity'] ?? 1)));

                if ($product && $product->is_active && $quantity <= $product->stock) {
                    $cart = $request->session()->get('cart', []);
                    $cart[$product->id] = min(99, ($cart[$product->id] ?? 0) + $quantity);
                    $request->session()->put('cart', $cart);

                    return redirect()->route('cart.index');
                }
            }
        }

        if ($request->user()->role === UserRole::Customer
            && $request->session()->has('url.intended')) {
            $intendedUrl = $request->session()->pull('url.intended');

            if (is_string($intendedUrl)) {
                return redirect()->to($intendedUrl);
            }
        }

        return $this->dashboardRedirect($request->user()->role);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function dashboardRedirect(UserRole $role): RedirectResponse
    {
        return redirect()->route($role->dashboardRouteName());
    }
}
