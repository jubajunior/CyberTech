<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class PaymentMethodManagementController extends Controller
{
    private const IMAGE_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function index(): View
    {
        return view('admin.payment-methods.index', [
            'paymentMethods' => PaymentMethod::query()
                ->with('qrImage:id,payment_method_id')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePaymentMethod($request, true);
        $qrImage = $validated['qr_image'] ?? null;
        unset($validated['qr_image']);

        $qrImageAttributes = $this->qrImageAttributes($qrImage);

        DB::transaction(function () use ($validated, $request, $qrImageAttributes): void {
            $paymentMethod = PaymentMethod::query()->create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'payment_number' => $validated['payment_number'] ?? null,
                'qr_image_path' => null,
                'requires_proof' => $request->boolean('requires_proof'),
                'is_active' => $request->boolean('is_active'),
                'sort_order' => $validated['sort_order'],
            ]);

            if ($qrImageAttributes !== null) {
                $paymentMethod->qrImage()->create($qrImageAttributes);
            }
        });

        return redirect()->route('admin.payment-methods.index')
            ->with('status', 'Payment method created.');
    }

    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $validated = $this->validatePaymentMethod($request, false, $paymentMethod);
        $qrImage = $validated['qr_image'] ?? null;
        unset($validated['qr_image']);

        $qrImageAttributes = $this->qrImageAttributes($qrImage);
        $formPrefix = 'payment_methods.'.$paymentMethod->id.'.';
        $removeQrImage = $request->boolean($formPrefix.'remove_qr_image');
        $isActive = $request->boolean($formPrefix.'is_active');
        $requiresProof = $request->boolean($formPrefix.'requires_proof');

        DB::transaction(function () use ($paymentMethod, $validated, $isActive, $requiresProof, $qrImageAttributes, $removeQrImage, $formPrefix): void {
            $activeMethodCount = PaymentMethod::query()
                ->where('is_active', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id'])
                ->count();
            $lockedPaymentMethod = PaymentMethod::query()
                ->lockForUpdate()
                ->findOrFail($paymentMethod->id);

            $this->ensureAnActiveMethodWillRemain(
                $lockedPaymentMethod,
                $isActive,
                $formPrefix.'is_active',
                $activeMethodCount,
            );

            $lockedPaymentMethod->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'payment_number' => $validated['payment_number'] ?? null,
                'qr_image_path' => $qrImageAttributes !== null || $removeQrImage
                    ? null
                    : $lockedPaymentMethod->qr_image_path,
                'requires_proof' => $requiresProof,
                'is_active' => $isActive,
                'sort_order' => $validated['sort_order'],
            ]);

            if ($qrImageAttributes !== null) {
                $lockedPaymentMethod->qrImage()->updateOrCreate([], $qrImageAttributes);
            } elseif ($removeQrImage) {
                $lockedPaymentMethod->qrImage()->delete();
            }
        });

        return redirect()->route('admin.payment-methods.index')
            ->with('status', 'Payment method updated.');
    }

    public function qrImage(PaymentMethod $paymentMethod): Response
    {
        $qrImage = $paymentMethod->qrImage;
        if ($qrImage !== null) {
            $fileData = $qrImage->file_data;
            $mimeType = $qrImage->mime_type;
        } else {
            $path = $paymentMethod->qr_image_path;
            abort_unless(is_string($path) && $path !== '', 404);
            abort_if(str_contains($path, '..') || str_starts_with($path, '/'), 404);

            if (str_starts_with($path, 'img/')) {
                $imagePath = public_path($path);
                abort_unless(is_file($imagePath), 404);
                $fileData = file_get_contents($imagePath);
                $mimeType = mime_content_type($imagePath);
            } else {
                $disk = Storage::disk('public');
                abort_unless($disk->exists($path), 404);
                $fileData = $disk->get($path);
                $mimeType = $disk->mimeType($path);
            }
        }

        abort_unless(
            is_string($fileData)
                && is_string($mimeType)
                && array_key_exists($mimeType, self::IMAGE_EXTENSIONS),
            404,
        );

        return response($fileData, 200, [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePaymentMethod(
        Request $request,
        bool $creating = false,
        ?PaymentMethod $paymentMethod = null,
    ): array {
        $rules = [
            'name' => ['required', 'array:en,bn,ar'],
            'name.en' => ['required', 'string', 'max:100'],
            'name.bn' => ['required', 'string', 'max:100'],
            'name.ar' => ['required', 'string', 'max:100'],
            'description' => ['required', 'array:en,bn,ar'],
            'description.en' => ['required', 'string', 'max:500'],
            'description.bn' => ['required', 'string', 'max:500'],
            'description.ar' => ['required', 'string', 'max:500'],
            'payment_number' => ['nullable', 'string', 'max:50'],
            'qr_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_qr_image' => ['nullable', 'boolean'],
            'requires_proof' => ['required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ];

        if ($creating) {
            $rules['code'] = [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z][a-z0-9_-]*$/',
                Rule::unique('payment_methods', 'code'),
            ];
        }

        if ($paymentMethod !== null) {
            $prefix = 'payment_methods.'.$paymentMethod->id.'.';
            $rules = collect($rules)
                ->mapWithKeys(fn (array $fieldRules, string $field): array => [$prefix.$field => $fieldRules])
                ->all();
        }

        $validated = $request->validate($rules);

        return $paymentMethod === null
            ? $validated
            : $validated['payment_methods'][$paymentMethod->id];
    }

    private function ensureAnActiveMethodWillRemain(
        PaymentMethod $paymentMethod,
        bool $isActive,
        string $errorKey,
        int $activeMethodCount,
    ): void {
        if (! $isActive && $paymentMethod->is_active) {
            if ($activeMethodCount <= 1) {
                throw ValidationException::withMessages([
                    $errorKey => __('At least one payment method must remain active.'),
                ]);
            }
        }
    }

    /**
     * @return array{mime_type: string, file_data: string}|null
     */
    private function qrImageAttributes(?UploadedFile $image): ?array
    {
        if ($image === null) {
            return null;
        }

        $fileData = $image->get();
        $mimeType = $image->getMimeType();
        if (! is_string($fileData) || ! is_string($mimeType)
            || ! array_key_exists($mimeType, self::IMAGE_EXTENSIONS)) {
            throw new RuntimeException('Unable to read the payment QR image.');
        }

        return [
            'mime_type' => $mimeType,
            'file_data' => $fileData,
        ];
    }
}
