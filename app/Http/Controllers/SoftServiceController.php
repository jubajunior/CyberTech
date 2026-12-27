<?php

namespace App\Http\Controllers;

use App\Models\SoftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SoftServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.soft-services.index', [
            'services' => SoftService::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');

        SoftService::create($validated);

        return redirect()->route('admin.soft-services.index')->with('status', __('Service created.'));
    }

    public function update(Request $request, SoftService $softService): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');

        $softService->update($validated);

        return redirect()->route('admin.soft-services.index')->with('status', __('Service updated.'));
    }

    public function destroy(SoftService $softService): RedirectResponse
    {
        $softService->delete();

        return redirect()->route('admin.soft-services.index')->with('status', __('Service deleted.'));
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
