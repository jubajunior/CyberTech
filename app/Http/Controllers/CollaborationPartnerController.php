<?php

namespace App\Http\Controllers;

use App\Models\CollaborationPartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Illuminate\View\View;

class CollaborationPartnerController extends Controller
{
    public function index(): View
    {
        return view('admin.collaborators.index', [
            'collaborators' => CollaborationPartner::orderBy('sort_order')->orderBy('id')->get(),
            'colors' => CollaborationPartner::COLORS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');

        CollaborationPartner::create($validated);

        return redirect()->route('admin.collaborators.index')->with('status', 'Collaborator created.');
    }

    public function update(Request $request, CollaborationPartner $collaborator): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');

        $collaborator->update($validated);

        return redirect()->route('admin.collaborators.index')->with('status', 'Collaborator updated.');
    }

    public function destroy(CollaborationPartner $collaborator): RedirectResponse
    {
        $collaborator->delete();

        return redirect()->route('admin.collaborators.index')->with('status', 'Collaborator deleted.');
    }

    /**
     * @return array<string, array<int, string|In>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:100'],
            'mark' => ['required', 'string', 'max:8'],
            'logo_url' => ['nullable', 'url:http,https', 'max:2048'],
            'color' => ['required', Rule::in(array_keys(CollaborationPartner::COLORS))],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
