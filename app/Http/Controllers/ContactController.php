<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactInquiryRequest;
use App\Models\ContactInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    /**
     * Store a new contact inquiry.
     */
    public function store(StoreContactInquiryRequest $request): JsonResponse|RedirectResponse
    {
        $inquiry = ContactInquiry::create([
            ...$request->safe()->except('website'),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        $firstName = Str::of($inquiry->full_name)->explode(' ')->first();
        $message = "Thanks, {$firstName}! Your project brief is with us. We'll reply within one business day.";

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->to(route('home').'#contact')->with('contact_success', $message);
    }
}
