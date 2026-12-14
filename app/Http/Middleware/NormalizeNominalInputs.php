<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizeNominalInputs
{
    /**
     * Integer Rupiah request keys that may arrive formatted with thousand-separator dots.
     *
     * @var array<int, string>
     */
    private const NOMINAL_FIELDS = [
        'amount',
        'amount_requested',
        'amount_approved',
        'realized_amount',
        'allocated_amount',
        'default_amount',
        'ticket_price',
        'target_amount',
        'paid_amount',
        'igu_amount',
    ];

    /**
     * Strip Indonesian thousand-separator dots from Rupiah nominal fields before validation.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $updates = [];

        foreach (self::NOMINAL_FIELDS as $field) {
            if (! $request->has($field)) {
                continue;
            }

            $value = $request->input($field);
            if (! is_string($value)) {
                continue;
            }

            $trimmed = trim($value);
            if ($trimmed !== '' && preg_match('/^-?[\d.]+$/', $trimmed) === 1) {
                $updates[$field] = str_replace('.', '', $trimmed);
            }
        }

        if ($updates !== []) {
            $request->merge($updates);
        }

        return $next($request);
    }
}
