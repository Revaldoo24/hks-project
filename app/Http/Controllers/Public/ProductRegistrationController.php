<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreProductRegistrationRequest;
use App\Models\Product;
use App\Models\ProductRegistration;
use App\Models\Subholding;
use Illuminate\Http\RedirectResponse;

class ProductRegistrationController extends Controller
{
    public function store(
        StoreProductRegistrationRequest $request,
        string $locale,
        Subholding $subholding
    ): RedirectResponse {
        abort_unless($subholding->is_active, 404);

        $validated = $request->validated();

        $product = null;
        if (filled($validated['product_id'] ?? null)) {
            $product = Product::query()
                ->where('subholding_id', $subholding->id)
                ->find($validated['product_id']);
        }

        ProductRegistration::query()->create([
            'subholding_id' => $subholding->id,
            'product_id' => $product?->id,
            'product_name' => $validated['product_name'] ?? null,
            'serial_number' => $validated['serial_number'],
            'purchase_date' => $validated['purchase_date'],
            'purchase_store' => $validated['purchase_store'] ?? null,
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'locale' => $locale,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('registration_success', __('site.product_registration_success'));
    }
}
