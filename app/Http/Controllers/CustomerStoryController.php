<?php

namespace App\Http\Controllers;

use App\Models\CustomerStory;
use Illuminate\View\View;

class CustomerStoryController extends Controller
{
    public function index(): View
    {
        return view('customer-stories.index', [
            'stories' => CustomerStory::query()
                ->where('is_active', true)
                ->with('media')
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->paginate(9),
        ]);
    }

    public function show(CustomerStory $customerStory): View
    {
        abort_unless($customerStory->is_active, 404);
        $customerStory->load('media');

        return view('customer-stories.show', ['story' => $customerStory]);
    }
}
