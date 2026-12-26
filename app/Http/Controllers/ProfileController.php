<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $locationOptions = config('bangladesh_locations');
        foreach ($locationOptions as &$division) {
            foreach ($division['districts'] as $districtKey => &$district) {
                $district['upazilas'] = config("bangladesh_upazilas.{$districtKey}", []);
            }
            unset($district);
        }
        unset($division);

        return view('profile.edit', [
            'area' => $request->user()->role === UserRole::SuperAdmin ? 'admin' : 'customer',
            'locationOptions' => $locationOptions,
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->getKey()),
            ],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('profile.edit')->with('status', __('Profile information updated successfully.'));
    }

    public function updateAddress(Request $request): RedirectResponse
    {
        $division = $request->string('division')->toString();
        $district = $request->string('district')->toString();
        $districts = config("bangladesh_locations.{$division}.districts", []);
        $upazilas = config("bangladesh_upazilas.{$district}", []);

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'division' => ['required', 'string', Rule::in(array_keys(config('bangladesh_locations', [])))],
            'district' => ['required', 'string', Rule::in(array_keys($districts))],
            'area_name' => ['required', 'string', Rule::in($upazilas)],
            'house_street' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update($validated);

        return redirect()->route('profile.edit')->with('status', __('Delivery address updated successfully.'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return redirect()->route('profile.edit')->with('status', __('Password updated successfully.'));
    }
}
