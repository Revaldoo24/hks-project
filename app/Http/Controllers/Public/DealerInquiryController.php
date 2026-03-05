<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreDealerInquiryRequest;
use App\Models\DealerInquiry;
use App\Models\Subholding;
use Illuminate\Http\RedirectResponse;

class DealerInquiryController extends Controller
{
    public function store(StoreDealerInquiryRequest $request, string $locale, Subholding $subholding): RedirectResponse
    {
        abort_unless($subholding->is_active, 404);

        $validated = $request->validated();

        DealerInquiry::query()->create([
            'subholding_id' => $subholding->id,
            'company_name' => $validated['company_name'],
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'message' => $validated['message'] ?? null,
            'locale' => $locale,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('dealer_inquiry_success', __('site.dealer_inquiry_success'));
    }
}
