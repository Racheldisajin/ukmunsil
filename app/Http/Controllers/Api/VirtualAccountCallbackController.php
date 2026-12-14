<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UkmVirtualAccount;
use App\Services\VirtualAccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VirtualAccountCallbackController extends Controller
{
    /**
     * Receive real-time payment settlement callback from Rectorate bank / payment gateway.
     */
    public function __invoke(Request $request, VirtualAccountService $virtualAccountService): JsonResponse
    {
        $secret = (string) config('services.rectorate_va.webhook_secret', '');

        if ($secret !== '') {
            $providedSignature = (string) $request->header('X-Signature', '');
            $expectedSignature = hash_hmac('sha256', $request->getContent(), $secret);

            if (! hash_equals($expectedSignature, $providedSignature)) {
                return response()->json(['message' => 'Invalid webhook signature.'], 401);
            }
        }

        $validated = $request->validate([
            'va_number' => ['required', 'string', 'exists:ukm_virtual_accounts,va_number'],
            'paid_amount' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $va = UkmVirtualAccount::where('va_number', $validated['va_number'])->firstOrFail();
        $settled = $virtualAccountService->settle(
            $va,
            (int) $validated['paid_amount'],
            $validated['notes'] ?? null,
            null,
            'webhook_bank'
        );

        return response()->json([
            'message' => 'Virtual Account settled and synchronized.',
            'data' => [
                'va_number' => $settled->va_number,
                'status' => $settled->status,
                'paid_amount' => $settled->paid_amount,
                'paid_at' => $settled->paid_at?->toIso8601String(),
            ],
        ]);
    }
}
