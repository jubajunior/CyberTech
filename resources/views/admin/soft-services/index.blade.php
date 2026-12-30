@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', isset($editingService) ? $editingService->translated('title') : __('Digital services'))
@section('breadcrumb', isset($editingService) ? $editingService->translated('title') : __('Digital services'))

@section('content')
    @php($fieldClasses = 'mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-violet-500 focus:ring-4 focus:ring-violet-500/10')
    <main class="mx-auto max-w-6xl space-y-7">
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-700" role="alert">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-violet-950 to-violet-800 p-6 text-white shadow-xl shadow-violet-950/10 sm:p-8">
            <div class="pointer-events-none absolute -end-16 -top-24 size-72 rounded-full bg-violet-400/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.16em] text-violet-100">
                        <span class="size-1.5 rounded-full bg-emerald-300" aria-hidden="true"></span>
                        {{ __('Store content') }}
                    </p>
                    <h1 class="mt-4 text-3xl font-black tracking-tight sm:text-4xl">{{ isset($editingService) ? $editingService->translated('title') : __('Digital services') }}</h1>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-violet-100/85">{{ __('Manage digital services, remote media links, and customer requirements.') }}</p>
                </div>
                @if (isset($editingService))
                    <a class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-bold text-white transition hover:bg-white/20" href="{{ route('admin.soft-services.index') }}">
                        <span aria-hidden="true">←</span> {{ __('Digital services') }}
                    </a>
                @else
                    <a class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-black text-violet-800 shadow-lg transition hover:-translate-y-0.5 hover:bg-violet-50" href="#add-service">
                        <span class="text-lg leading-none" aria-hidden="true">+</span> {{ __('Add service') }}
                    </a>
                @endif
            </div>
        </section>

        @unless (isset($editingService))
            <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Digital services') }}">
                @foreach ([
                    ['label' => __('Digital services'), 'value' => $services->count(), 'icon' => '◇', 'color' => 'text-violet-700', 'surface' => 'bg-violet-50'],
                    ['label' => __('Visible'), 'value' => $services->where('is_active', true)->count(), 'icon' => '●', 'color' => 'text-emerald-700', 'surface' => 'bg-emerald-50'],
                    ['label' => __('Hidden'), 'value' => $services->where('is_active', false)->count(), 'icon' => '○', 'color' => 'text-slate-500', 'surface' => 'bg-slate-100'],
                    ['label' => __('Current media'), 'value' => $services->sum(fn ($service) => $service->media->count()), 'icon' => '▧', 'color' => 'text-amber-700', 'surface' => 'bg-amber-50'],
                ] as $stat)
                    <article class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span @class(['grid size-11 shrink-0 place-items-center rounded-xl text-lg', $stat['surface'], $stat['color']]) aria-hidden="true">{{ $stat['icon'] }}</span>
                        <span class="min-w-0">
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">{{ $stat['label'] }}</span>
                            <span class="mt-1 block text-2xl font-black text-slate-950">{{ $stat['value'] }}</span>
                        </span>
                    </article>
                @endforeach
            </section>
        @endunless

        @unless (isset($editingService))
            <details id="add-service" @if ($errors->any() && old('service_id') === null) open @endif class="group overflow-hidden rounded-2xl border border-violet-200 bg-white shadow-sm shadow-violet-900/5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 bg-violet-50/70 px-5 py-4 marker:hidden transition hover:bg-violet-50 sm:px-7">
                    <span>
                        <span class="block font-black text-slate-950">{{ __('Add service') }}</span>
                        <span class="mt-1 block text-xs font-medium text-slate-500">{{ __('Active services are shown in the homepage section. Customers can provide requested files during checkout.') }}</span>
                    </span>
                    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-violet-700 text-xl font-bold text-white transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <form method="POST" action="{{ route('admin.soft-services.store') }}" class="grid gap-5 border-t border-slate-100 p-5 sm:p-7">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <fieldset class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4 sm:col-span-2 md:grid-cols-3">
                            <legend class="px-2 text-sm font-black text-slate-800">{{ __('Service title') }}</legend>
                            @foreach ($locales as $locale => $localeName)
                                <label class="text-sm font-bold text-slate-700">{{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="translations[title][{{ $locale }}]" value="{{ old('translations.title.'.$locale) }}" maxlength="120" required></label>
                            @endforeach
                        </fieldset>
                        <label class="text-sm font-bold text-slate-700">{{ __('Price (BDT, optional)') }}<input class="{{ $fieldClasses }}" name="price" type="number" min="0" max="99999999" step="0.01" value="{{ old('price') }}"></label>
                        <fieldset class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4 sm:col-span-2 md:grid-cols-3">
                            <legend class="px-2 text-sm font-black text-slate-800">{{ __('Service description') }}</legend>
                            @foreach ($locales as $locale => $localeName)
                                <label class="text-sm font-bold text-slate-700">{{ $localeName }}<textarea dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="translations[description][{{ $locale }}]" rows="3" maxlength="2000" required>{{ old('translations.description.'.$locale) }}</textarea></label>
                            @endforeach
                        </fieldset>
                        <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Banner image URL') }}<input class="{{ $fieldClasses }}" name="image_url" type="url" value="{{ old('image_url') }}" maxlength="2048"></label>
                        <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('YouTube or Google Photos links (optional)') }}<textarea class="{{ $fieldClasses }} font-normal" name="media_links" rows="4" maxlength="21000" placeholder="https://youtu.be/VIDEO_ID&#10;https://photos.app.goo.gl/SHARE_ID">{{ old('media_links') }}</textarea><span class="mt-1 block text-xs font-normal text-slate-500">{{ __('Paste public links, one per line. YouTube videos are embedded; set Google Photos sharing to Anyone with the link. Up to 10 links per service.') }}</span></label>
                        <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="{{ $fieldClasses }}" name="sort_order" type="number" min="0" value="{{ old('sort_order', $services->count()) }}" required></label>
                    </div>
                    <div class="rounded-xl border border-violet-100 bg-violet-50/40 p-4" data-requirements-container>
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-black text-slate-950">{{ __('Required information boxes') }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ __('Add fields customers must or may complete when ordering.') }}</p>
                            </div>
                            <button class="rounded-lg border border-violet-300 bg-white px-3 py-2 text-xs font-bold text-violet-700 transition hover:bg-violet-100" type="button" data-add-requirement>{{ __('Add box') }}</button>
                        </div>
                        <div class="mt-3 space-y-2" data-requirements-list data-next-index="0"></div>
                    </div>
                    <div class="flex flex-col gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-500" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> {{ __('Show on homepage') }}</label>
                        <button class="inline-flex items-center justify-center gap-2 rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-violet-700/15 transition hover:-translate-y-0.5 hover:bg-violet-800" type="submit"><span aria-hidden="true">+</span> {{ __('Add service') }}</button>
                    </div>
                </form>
            </details>
        @endunless

        <section class="space-y-4" aria-label="{{ __('Manage digital services') }}">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-xl font-black tracking-tight text-slate-950">{{ __('Manage digital services') }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ __('Digital services') }} <span class="font-bold text-slate-700">{{ $services->count() }}</span></p>
                </div>
            </div>
            @forelse ($services as $service)
                <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:border-violet-200 hover:shadow-md">
                    <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white p-5 sm:p-6">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-violet-100 text-lg font-black text-violet-800 ring-4 ring-violet-50" aria-hidden="true">{{ mb_substr($service->translated('title'), 0, 1) }}</span>
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate text-base font-black text-slate-950"><a class="rounded-sm hover:text-violet-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600" href="{{ route('admin.soft-services.edit', $service) }}">{{ $service->translated('title') }}</a></h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $service->price !== null ? '৳'.number_format((float) $service->price, 2) : __('Contact for pricing') }} <span class="mx-1 text-slate-300">·</span> {{ __('Sort order') }}: {{ $service->sort_order }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold',
                                'bg-emerald-50 text-emerald-700' => $service->is_active,
                                'bg-slate-100 text-slate-500' => ! $service->is_active,
                            ])>
                                <span class="size-1.5 rounded-full {{ $service->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}" aria-hidden="true"></span>
                                {{ $service->is_active ? __('Visible') : __('Hidden') }}
                            </span>
                            <a class="grid size-9 place-items-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700" href="{{ route('admin.soft-services.edit', $service) }}" aria-label="{{ __('Edit service') }}: {{ $service->translated('title') }}" title="{{ __('Edit service') }}">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="space-y-5 p-5 sm:p-6">
                        <p class="text-sm leading-6 text-slate-600">{{ $service->translated('description') }}</p>
                    @if ($service->media->isNotEmpty())
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($service->media as $media)
                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                    <div class="aspect-video bg-slate-100">
                                        @if ($media->youtubeThumbnailUrl())
                                            <img class="size-full object-cover" src="{{ $media->youtubeThumbnailUrl() }}" alt="{{ $service->translated('title') }}" loading="lazy">
                                        @elseif ($media->imageUrl())
                                            <img class="size-full object-cover" src="{{ $media->imageUrl() }}" alt="{{ $service->translated('title') }}" loading="lazy">
                                        @else
                                            <a class="grid size-full place-items-center bg-gradient-to-br from-amber-100 to-violet-100 text-sm font-black text-violet-900" href="{{ $media->media_url }}" target="_blank" rel="noopener noreferrer">{{ __('Google Photos link') }} ↗</a>
                                        @endif
                                    </div>
                                    @if ($media->media_url)
                                        <a class="block truncate px-3 py-2 text-xs font-bold text-violet-700 underline" href="{{ $media->media_url }}" target="_blank" rel="noopener noreferrer">{{ $media->media_url }}</a>
                                    @else
                                        <a class="block truncate px-3 py-2 text-xs font-bold text-violet-700 underline" href="{{ $media->imageUrl() }}" target="_blank" rel="noopener noreferrer">{{ __('Uploaded photo') }}</a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if ($service->bannerImageUrl())
                        <div class="relative aspect-video w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 shadow-sm">
                            <img class="size-full object-cover" src="{{ $service->bannerImageUrl() }}" alt="{{ $service->translated('title') }}">
                            @if ($service->banner_image_path)
                                <span class="absolute bottom-2 start-2 rounded-full bg-slate-950/75 px-3 py-1 text-xs font-bold text-white">{{ __('Legacy uploaded banner') }}</span>
                            @endif
                        </div>
                    @endif

                    <details id="edit-service-{{ $service->id }}" data-edit-details @if (isset($editingService) || (string) old('service_id') === (string) $service->id) open @endif class="group overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/70">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-4 marker:hidden transition hover:bg-violet-50/70 sm:px-5">
                            <span class="min-w-0">
                                <span class="block text-sm font-black text-slate-900">{{ __('Edit service') }}</span>
                                <span class="mt-1 block text-xs text-slate-500">{{ __('Save changes') }} <span data-edit-state></span></span>
                            </span>
                            <svg class="size-5 shrink-0 text-violet-700 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="border-t border-slate-200 bg-white p-4 sm:p-5">
                    <form method="POST" action="{{ route('admin.soft-services.update', $service) }}" class="grid gap-5">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <fieldset class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4 sm:col-span-2 md:grid-cols-3">
                                <legend class="px-2 text-sm font-black text-slate-800">{{ __('Service title') }}</legend>
                                @foreach ($locales as $locale => $localeName)
                                    <label class="text-sm font-bold text-slate-700">{{ $localeName }}<input dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="translations[title][{{ $locale }}]" value="{{ old('translations.title.'.$locale, $service->translated('title', $locale)) }}" maxlength="120" required></label>
                                @endforeach
                            </fieldset>
                            <label class="text-sm font-bold text-slate-700">{{ __('Price (BDT, optional)') }}<input class="{{ $fieldClasses }}" name="price" type="number" min="0" max="99999999" step="0.01" value="{{ old('price', $service->price) }}"></label>
                            <fieldset class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4 sm:col-span-2 md:grid-cols-3">
                                <legend class="px-2 text-sm font-black text-slate-800">{{ __('Service description') }}</legend>
                                @foreach ($locales as $locale => $localeName)
                                    <label class="text-sm font-bold text-slate-700">{{ $localeName }}<textarea dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="{{ $fieldClasses }}" name="translations[description][{{ $locale }}]" rows="3" maxlength="2000" required>{{ old('translations.description.'.$locale, $service->translated('description', $locale)) }}</textarea></label>
                                @endforeach
                            </fieldset>
                            <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Banner image URL') }}<input class="{{ $fieldClasses }}" name="image_url" type="url" value="{{ old('image_url', $service->image_url) }}" maxlength="2048"></label>
                            @if ($service->banner_image_path)
                                <label class="flex items-center gap-2 text-sm font-bold text-rose-700 sm:col-span-2"><input type="checkbox" name="remove_banner_image" value="1"> {{ __('Remove uploaded banner image') }}</label>
                            @endif
                            <label class="text-sm font-bold text-slate-700">{{ __('Sort order') }}<input class="{{ $fieldClasses }}" name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order) }}" required></label>
                        </div>
                        <fieldset class="rounded-xl border border-slate-200 p-4">
                            <legend class="px-2 text-sm font-black text-slate-800">{{ __('Current media') }}</legend>
                            @if ($service->media->isNotEmpty())
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($service->media as $media)
                                        <label class="flex items-start gap-3 rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
                                            <input class="mt-1 rounded border-slate-300 text-rose-600" type="checkbox" name="remove_media_ids[]" value="{{ $media->id }}">
                                            <span class="min-w-0 flex-1">
                                                <span class="block font-bold text-slate-800">{{ $media->file_path ? __('Uploaded photo') : ($media->media_type === 'video' ? __('YouTube video') : __('Google Photos media')) }}</span>
                                                <span class="mt-1 block break-all">{{ $media->media_url ?: $media->file_path }}</span>
                                                <span class="mt-1 block font-bold text-rose-600">{{ __('Select to remove') }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-slate-500">{{ __('No media yet.') }}</p>
                            @endif
                        </fieldset>
                        <label class="text-sm font-bold text-slate-700">{{ __('Add YouTube or Google Photos links') }}<textarea class="{{ $fieldClasses }} font-normal" name="media_links" rows="3" maxlength="21000" placeholder="https://youtu.be/VIDEO_ID&#10;https://photos.app.goo.gl/SHARE_ID">{{ old('media_links') }}</textarea><span class="mt-1 block text-xs font-normal text-slate-500">{{ __('Add public links one per line. Up to 10 media links per service. Google Photos links must be shared with anyone who has the link.') }}</span></label>
                        @error('media_links')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
                        @error('media_urls.*')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
                        @error('remove_media_ids')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
                        <div class="rounded-xl border border-violet-100 bg-violet-50/40 p-4" data-requirements-container>
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-black text-slate-950">{{ __('Required information boxes') }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ __('Delete a box from this list or add another one.') }}</p>
                                </div>
                                <button class="rounded-lg border border-violet-300 bg-white px-3 py-2 text-xs font-bold text-violet-700" type="button" data-add-requirement>{{ __('Add box') }}</button>
                            </div>
                            <div class="mt-3 space-y-2" data-requirements-list data-next-index="{{ $service->requirements->count() }}">
                                @foreach ($service->requirements as $index => $requirement)
                                    <div class="grid gap-2 rounded-xl border border-slate-200 bg-white p-3 sm:grid-cols-[1fr_180px_120px_auto]" data-requirement-row>
                                        <input class="rounded-lg border border-slate-300 px-3 py-2 text-sm" name="requirements[{{ $index }}][label]" value="{{ $requirement->label }}" maxlength="120" placeholder="{{ __('Field label') }}" required>
                                        <select class="rounded-lg border border-slate-300 px-3 py-2 text-sm" name="requirements[{{ $index }}][field_type]">
                                            @foreach (['text' => __('Text'), 'textarea' => __('Long text'), 'url' => __('URL'), 'email' => __('Email'), 'phone' => __('Phone'), 'file' => __('File upload')] as $type => $label)
                                                <option value="{{ $type }}" @selected($requirement->field_type === $type)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <label class="flex items-center gap-2 text-xs font-bold text-slate-700"><input type="checkbox" name="requirements[{{ $index }}][is_required]" value="1" @checked($requirement->is_required)> {{ __('Required') }}</label>
                                        <input type="hidden" name="requirements[{{ $index }}][sort_order]" value="{{ $requirement->sort_order }}">
                                        <button class="justify-self-end rounded-lg px-2 py-1 text-xs font-bold text-rose-600" type="button" data-remove-requirement>{{ __('Delete') }}</button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input class="size-4 rounded border-slate-300 text-violet-700 focus:ring-violet-500" type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> {{ __('Show on homepage') }}</label>
                            <div class="flex flex-wrap justify-end gap-2">
                                <button class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50" type="button" data-close-edit>{{ __('Cancel') }}</button>
                                <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                            </div>
                        </div>
                    </form>
                        </div>
                    </details>
                    </div>
                    <form method="POST" action="{{ route('admin.soft-services.destroy', $service) }}" class="border-t border-slate-100 bg-white px-5 py-3 sm:px-6" onsubmit="return confirm(@js(__('Delete this service?')))">
                        @csrf
                        @method('DELETE')
                        <button class="inline-flex items-center gap-2 rounded-lg px-2 py-1 text-sm font-bold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700" type="submit"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg>{{ __('Delete service') }}</button>
                    </form>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-slate-500">{{ __('No services yet. Add one above to display it on the homepage.') }}</p>
            @endforelse
        </section>
    </main>
@endsection
@push('scripts')
<script data-requirement-editor>
document.querySelectorAll('[data-add-requirement]').forEach((button) => {
    button.addEventListener('click', () => {
        const container = button.closest('[data-requirements-container]');
        const list = container?.querySelector('[data-requirements-list]');
        if (!list) {
            return;
        }

        const index = Number(list.dataset.nextIndex);
        list.dataset.nextIndex = String(index + 1);
        const row = document.createElement('div');
        row.className = 'grid gap-2 rounded-xl border border-slate-200 bg-white p-3 sm:grid-cols-[1fr_180px_120px_auto]';
        row.dataset.requirementRow = '';
        row.innerHTML = `
            <input class="rounded-lg border border-slate-300 px-3 py-2 text-sm" name="requirements[${index}][label]" maxlength="120" placeholder="{{ __('Field label') }}" required>
            <select class="rounded-lg border border-slate-300 px-3 py-2 text-sm" name="requirements[${index}][field_type]">
                <option value="text">{{ __('Text') }}</option>
                <option value="textarea">{{ __('Long text') }}</option>
                <option value="url">{{ __('URL') }}</option>
                <option value="email">{{ __('Email') }}</option>
                <option value="phone">{{ __('Phone') }}</option>
                <option value="file">{{ __('File upload') }}</option>
            </select>
            <label class="flex items-center gap-2 text-xs font-bold text-slate-700"><input type="checkbox" name="requirements[${index}][is_required]" value="1"> {{ __('Required') }}</label>
            <input type="hidden" name="requirements[${index}][sort_order]" value="${index}">
            <button class="justify-self-end rounded-lg px-2 py-1 text-xs font-bold text-rose-600" type="button" data-remove-requirement>{{ __('Delete') }}</button>
        `;
        list.appendChild(row);
    });
});

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const removeButton = event.target.closest('[data-remove-requirement]');
    if (removeButton) {
        removeButton.closest('[data-requirement-row]').remove();
    }
});
</script>
@endpush
