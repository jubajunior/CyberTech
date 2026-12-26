<div>
    <!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
</div>
@php
    $notifications = [];
    $statusMessage = session('status');
    $newsletterMessage = session('newsletter_status');
    $errorMessage = session('error');

    if (is_string($statusMessage) && $statusMessage !== '') {
        $notifications[] = ['type' => 'success', 'message' => $statusMessage];
    }

    if (is_string($newsletterMessage) && $newsletterMessage !== '') {
        $notifications[] = ['type' => 'success', 'message' => $newsletterMessage];
    }

    if (is_string($errorMessage) && $errorMessage !== '') {
        $notifications[] = ['type' => 'error', 'message' => $errorMessage];
    } elseif ($errors->any()) {
        $notifications[] = ['type' => 'error', 'message' => $errors->first()];
    }
@endphp

<div
    class="pointer-events-none fixed inset-x-0 top-36 z-[100] flex flex-col items-center gap-3 px-4 lg:top-4 lg:items-end"
    data-toast-container
    data-toast-dismiss-label="{{ __('Dismiss notification') }}"
    aria-live="polite"
    aria-relevant="additions text"
>
    @foreach ($notifications as $notification)
        <div
            @class([
                'pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-2xl border px-4 py-3.5 shadow-xl shadow-slate-950/10 backdrop-blur transition duration-300',
                'border-emerald-200 bg-white/95 text-emerald-900' => $notification['type'] === 'success',
                'border-rose-200 bg-white/95 text-rose-900' => $notification['type'] === 'error',
            ])
            data-status-toast
            data-toast-kind="{{ $notification['type'] }}"
            data-toast-duration="{{ $notification['type'] === 'error' ? 8000 : 5000 }}"
            role="{{ $notification['type'] === 'error' ? 'alert' : 'status' }}"
        >
            <span @class([
                'mt-0.5 grid size-8 shrink-0 place-items-center rounded-full',
                'bg-emerald-100 text-emerald-700' => $notification['type'] === 'success',
                'bg-rose-100 text-rose-700' => $notification['type'] === 'error',
            ]) aria-hidden="true">
                @if ($notification['type'] === 'success')
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m5 12 4 4L19 6"/></svg>
                @else
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 8v5m0 3h.01"/><circle cx="12" cy="12" r="9"/></svg>
                @endif
            </span>
            <p class="min-w-0 flex-1 pt-1 text-sm font-semibold leading-6">{{ $notification['message'] }}</p>
            <button
                class="grid size-8 shrink-0 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600"
                type="button"
                data-dismiss-status
                aria-label="{{ __('Dismiss notification') }}"
            >&times;</button>
        </div>
    @endforeach
</div>