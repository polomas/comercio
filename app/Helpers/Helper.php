<?php

use App\Models\Cart;
use App\Models\Currency;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

if (!function_exists('totalCartItems')) {
    function totalCartItems(): int
    {
        if (Auth::check()) {
            return (int) Cart::where('user_id', Auth::id())->sum('product_qty');
        }

        $sessionId = Session::get('session_id');
        if (!$sessionId) {
            $sessionId = Session::getId();
            Session::put('session_id', $sessionId);
        }
        return (int) Cart::where('session_id', $sessionId)->sum('product_qty');
    }
}

if (!function_exists('tracking_url')) {
    /**
     * Generate a tracking URL for a given shipping partner and tracking number.
     * Returns null if no tracking number provided.
     */
    function tracking_url(?string $partner, ?string $trackingNumber): ?string
    {
        if (empty($trackingNumber)) return null;

        $tn = urlencode(trim($trackingNumber));
        $p = strtolower(trim((string) $partner));

        // Common carriers
        if (strpos($p, 'fedex') !== false) {
            return "https://www.fedex.com/apps/fedextrack/?tracknumbers={$tn}";
        }

        if (strpos($p, 'ups') !== false) {
            return "https://www.ups.com/track?tracknum={$tn}";
        }

        if (strpos($p, 'dhl') !== false) {
            return "https://www.dhl.com/global-en/home/tracking.html?tracking-id={$tn}";
        }

        if (strpos($p, 'usps') !== false || strpos($p, 'united states postal') !== false) {
            return "https://tools.usps.com/go/TrackConfirmAction?tLabels={$tn}";
        }

        if (strpos($p, 'royal') !== false || strpos($p, 'royal mail') !== false) {
            return "https://www.royalmail.com/track-your-item#/tracking-results/{$tn}";
        }

        if (strpos($p, 'correos') !== false || strpos($p, 'spanish') !== false) {
            return "https://www.correos.es/ss/Satellite/site/aplicacion-tracking?qtext={$tn}";
        }

        // Fallback: search for tracking on Google
        return "https://www.google.com/search?q=" . urlencode('track ' . $trackingNumber);
    }
}

if (!function_exists('getBaseCurrency')) {
    function getBaseCurrency()
    {
        return Currency::where('is_base', true)->first();
    }
}

if (!function_exists('getCurrentCurrency')) { // ❌ CORREGIDO: getBaseCurrency → getCurrentCurrency
    function getCurrentCurrency()
    { // ❌ CORREGIDO: getBaseCurrency → getCurrentCurrency
        $code = Session::get('currency_code') ?: Cookie::get('currency_code');
        if ($code) {
            $c = Currency::where('code', $code)->where('status', 1)->first(); // ❌ CORREGIDO: sintaxis WHERE
            if ($c) return $c;
        }
        return getBaseCurrency(); // ✅ CORREGIDO: llamada correcta
    }
}

if (!function_exists('formatCurrency')) {
    function formatCurrency($amount)
    {
        $currency = getCurrentCurrency(); // ❌ CORREGIDO: getBaseCurrency → getCurrentCurrency
        if (!$currency) { // ❌ CORREGIDO: lógica invertida
            return number_format((float)$amount, 2); // Fallback si no hay currency
        }
        $rate = (float)$currency->rate;
        $converted = (float)$amount * $rate; // ❌ CORREGIDO: typo $coverted → $converted
        return ($currency->symbol ?? $currency->code) . number_format($converted, 2); // ❌ CORREGIDO: numfmt_format → number_format
    }
}
