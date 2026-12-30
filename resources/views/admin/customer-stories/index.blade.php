@extends('layouts.dashboard', ['area' => 'admin'])
@section('title', __('News'))
@section('breadcrumb', __('News'))

@section('content')
    <main class="mx-auto max-w-6xl space-y-6">
        <header>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-violet-600">{{ __('Store content') }}</p>
            <h1 class="mt-1 text-2xl font-black text-slate-950">{{ __('News') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('Publish customer news using YouTube or Google Photos links. Media files are not uploaded to this site.') }}</p>
        </header>

        <form method="POST" action="{{ route('admin.customer-stories.store') }}" class="grid gap-4 rounded-2xl border border-violet-100 bg-white p-5 shadow-sm sm:p-7">
            @csrf
            <div>
                <h2 class="text-lg font-black text-slate-950">{{ __('Create a customer post') }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ __('Add 1–10 public YouTube or Google Photos links, one per line. No image or video files are uploaded or stored here.') }}</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="text-sm font-bold text-slate-700">{{ __('Post title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="title" value="{{ old('title') }}" maxlength="180" required></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Product') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="product_name" value="{{ old('product_name') }}" maxlength="180" placeholder="{{ __('Product name') }}"></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Product link URL (optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="product_url" type="url" value="{{ old('product_url') }}" maxlength="2048" placeholder="https://example.com/product"></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Customer name (optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="customer_name" value="{{ old('customer_name') }}" maxlength="120"></label>
                <label class="text-sm font-bold text-slate-700">{{ __('Display order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}" required></label>
                <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Story details') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="body" rows="5" maxlength="20000" required>{{ old('body') }}</textarea></label>
                <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('YouTube or Google Photos links') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 font-normal" name="media_links" rows="4" maxlength="21000" placeholder="https://youtu.be/VIDEO_ID&#10;https://photos.app.goo.gl/SHARE_ID" required>{{ old('media_links') }}</textarea><span class="mt-1 block text-xs font-normal text-slate-500">{{ __('Paste one public link per line. Set Google Photos sharing to “Anyone with the link”. Google Photos share links open in a new tab; YouTube videos are embedded.') }}</span></label>
            </div>
            @error('product_url')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
            @error('media_links')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
            @error('media_urls.*')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
            <label class="flex items-start gap-2 text-sm font-bold text-slate-700"><input class="mt-1 size-4 rounded border-slate-300 text-violet-600" type="checkbox" name="is_active" value="1" @checked(old('is_active', true))><span>{{ __('Publish this post publicly') }}<span class="mt-1 block text-xs font-normal text-slate-500">{{ __('Only share photos or videos when you have permission to share them.') }}</span></span></label>
            <button class="justify-self-end rounded-xl bg-violet-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Publish post') }}</button>
        </form>

        <section class="space-y-4" aria-label="{{ __('Manage news') }}">
            @forelse ($stories as $story)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="mb-5 flex flex-wrap items-start gap-4">
                        <div class="grid size-20 shrink-0 grid-cols-2 gap-1 overflow-hidden rounded-xl bg-slate-100">
                            @forelse ($story->media->take(4) as $media)
                                @if ($media->youtubeThumbnailUrl())
                                    <img class="size-full object-cover" src="{{ $media->youtubeThumbnailUrl() }}" alt="">
                                @elseif ($media->isGooglePhotosImage())
                                    <img class="size-full object-cover" src="{{ $media->media_url }}" alt="">
                                @elseif ($media->media_url)
                                    <span class="grid size-full place-items-center bg-amber-100 px-1 text-center text-[9px] font-black text-amber-900">{{ __('Google Photos link') }}</span>
                                @elseif ($media->media_type === 'video' && $media->file_path)
                                    <video class="size-full object-cover" src="{{ asset('storage/'.$media->file_path) }}" muted preload="metadata"></video>
                                @elseif ($media->file_path)
                                    <img class="size-full object-cover" src="{{ asset('storage/'.$media->file_path) }}" alt="">
                                @endif
                            @empty
                                <span class="col-span-2 grid place-items-center text-center text-[10px] font-bold text-slate-500">{{ __('Media link needed') }}</span>
                            @endforelse
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="font-black text-slate-950">{{ $story->title }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $story->customer_name ?: __('Customer') }}@if ($story->product_name) · {{ $story->product_name }}@endif · {{ __(':count media files', ['count' => $story->media->count()]) }}</p>
                            <span @class([
                                'mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold',
                                'bg-emerald-50 text-emerald-700' => $story->is_active,
                                'bg-slate-100 text-slate-500' => ! $story->is_active,
                            ])>{{ $story->is_active ? __('Published') : __('Hidden') }}</span>
                        </div>
                        @if ($story->is_active)
                            <a class="rounded-lg border border-violet-200 px-3 py-2 text-xs font-bold text-violet-700 hover:bg-violet-50" href="{{ route('customer-stories.show', $story) }}" target="_blank" rel="noopener">{{ __('View post') }}</a>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.customer-stories.update', $story) }}" class="grid gap-4 border-t border-slate-100 pt-5">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="text-sm font-bold text-slate-700">{{ __('Post title') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="title" value="{{ $story->title }}" maxlength="180" required></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Product') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="product_name" value="{{ $story->product_name }}" maxlength="180"></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Product link URL (optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="product_url" type="url" value="{{ old('product_url', $story->product_url) }}" maxlength="2048" placeholder="https://example.com/product"></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Customer name (optional)') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="customer_name" value="{{ $story->customer_name }}" maxlength="120"></label>
                            <label class="text-sm font-bold text-slate-700">{{ __('Display order') }}<input class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="sort_order" type="number" min="0" value="{{ $story->sort_order }}" required></label>
                            <label class="text-sm font-bold text-slate-700 sm:col-span-2">{{ __('Story details') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3" name="body" rows="4" maxlength="20000" required>{{ $story->body }}</textarea></label>
                        </div>
                        @error('product_url')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror

                        <fieldset class="rounded-xl border border-slate-200 p-4">
                            <legend class="px-2 text-sm font-black text-slate-800">{{ __('Current media links') }}</legend>
                            @if ($story->media->isNotEmpty())
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($story->media as $media)
                                        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-2 text-xs text-slate-600">
                                            @if ($media->youtubeThumbnailUrl())
                                                <img class="size-16 rounded-lg object-cover" src="{{ $media->youtubeThumbnailUrl() }}" alt="">
                                            @elseif ($media->isGooglePhotosImage())
                                                <img class="size-16 rounded-lg object-cover" src="{{ $media->media_url }}" alt="">
                                            @elseif ($media->media_url)
                                                <span class="grid size-16 shrink-0 place-items-center rounded-lg bg-amber-100 p-1 text-center font-bold text-amber-900">{{ __('Google Photos') }}</span>
                                            @elseif ($media->media_type === 'video' && $media->file_path)
                                                <video class="size-16 rounded-lg bg-slate-200 object-cover" src="{{ asset('storage/'.$media->file_path) }}" muted preload="metadata"></video>
                                            @elseif ($media->file_path)
                                                <img class="size-16 rounded-lg object-cover" src="{{ asset('storage/'.$media->file_path) }}" alt="">
                                            @endif
                                            <span class="min-w-0 flex-1">
                                                @if ($media->media_url)
                                                    <a class="font-bold text-violet-700 underline" href="{{ $media->media_url }}" target="_blank" rel="noopener noreferrer">{{ $media->media_type === 'video' ? __('Open YouTube video') : __('Open Google Photos') }}</a>
                                                @else
                                                    {{ $media->media_type === 'video' ? __('Legacy video') : __('Legacy photo') }}
                                                @endif
                                            </span>
                                            <label class="flex items-center gap-2 font-bold text-rose-600"><input class="rounded border-slate-300 text-rose-600" type="checkbox" name="remove_media_ids[]" value="{{ $media->id }}"> {{ __('Remove') }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-slate-500">{{ __('No media links yet.') }}</p>
                            @endif
                        </fieldset>

                        <label class="text-sm font-bold text-slate-700">{{ __('Add YouTube or Google Photos links') }}<textarea class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-3 font-normal" name="media_links" rows="3" maxlength="21000" placeholder="https://youtu.be/VIDEO_ID&#10;https://photos.app.goo.gl/SHARE_ID"></textarea><span class="mt-1 block text-xs font-normal text-slate-500">{{ __('One public link per line. Google Photos links open in a new tab; YouTube videos are embedded.') }}</span></label>
                        @error('media_links')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
                        @error('media_urls.*')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
                        @error('remove_media_ids')<p class="text-sm font-bold text-rose-600">{{ $message }}</p>@enderror
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input class="size-4 rounded border-slate-300 text-violet-600" type="checkbox" name="is_active" value="1" @checked($story->is_active)> {{ __('Publish this post publicly') }}</label>
                            <button class="rounded-xl bg-violet-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-violet-800" type="submit">{{ __('Save changes') }}</button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.customer-stories.destroy', $story) }}" class="mt-4 border-t border-slate-100 pt-4" onsubmit="return confirm(@js(__('Delete this customer post and its media?')))">
                        @csrf
                        @method('DELETE')
                        <button class="text-sm font-bold text-rose-600 hover:text-rose-700" type="submit">{{ __('Delete post') }}</button>
                    </form>
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-slate-500">{{ __('No news posts yet. Create one above to share an update.') }}</p>
            @endforelse
            <div>{{ $stories->links() }}</div>
        </section>
    </main>
@endsection
