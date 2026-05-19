<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('userIsAdmin')) {
    function userIsAdmin($user = null): bool
    {
        $user ??= Auth::user();
        return $user && ($user->role ?? null) === 'admin';
    }
}

if (!function_exists('userIsResident')) {
    function userIsResident($user = null): bool
    {
        $user ??= Auth::user();
        return $user && ($user->role ?? null) === 'resident';
    }
}

if (!function_exists('getFullAddress')) {
    function getFullAddress($user): string
    {
        if (!$user || !($user->address_details ?? null)) {
            return 'N/A';
        }
        $addr = $user->address_details;
        if (is_string($addr)) {
            $addr = json_decode($addr, true) ?? [];
        }
        $parts = array_filter([
            $addr['purok'] ?? null,
            $addr['barangay'] ?? null,
            $addr['municipality'] ?? null,
            $addr['province'] ?? null,
        ]);
        return implode(', ', $parts);
    }
}

if (!function_exists('getAddressDetails')) {
    function getAddressDetails($user): array
    {
        if (!$user || !($user->address_details ?? null)) {
            return [];
        }
        $addr = $user->address_details;
        if (is_string($addr)) {
            return json_decode($addr, true) ?? [];
        }
        return (array) $addr;
    }
}

if (!function_exists('getUserAge')) {
    function getUserAge($user): ?int
    {
        if (!$user || !($user->birthdate ?? null)) {
            return null;
        }
        $bday = $user->birthdate;
        if ($bday instanceof \Carbon\Carbon) {
            return $bday->age;
        }
        if (is_string($bday)) {
            return \Carbon\Carbon::parse($bday)->age;
        }
        return null;
    }
}

if (!function_exists('formatUserBirthdate')) {
    function formatUserBirthdate($user, string $format = 'F j, Y'): ?string
    {
        if (!$user || !($user->birthdate ?? null)) {
            return null;
        }
        $bday = $user->birthdate;
        if ($bday instanceof \Carbon\Carbon) {
            return $bday->format($format);
        }
        if (is_string($bday)) {
            return \Carbon\Carbon::parse($bday)->format($format);
        }
        return null;
    }
}

if (!function_exists('isRequestReadyForPdf')) {
    function isRequestReadyForPdf($request): bool
    {
        if (!in_array($request->status ?? null, ['approved', 'ready', 'released'])) {
            return false;
        }
        $fee = $request->document_type_fee ?? ($request->documentType->fee ?? 0);
        if ($fee > 0) {
            $paymentStatus = $request->payment_status ?? ($request->payment->status ?? null);
            return $paymentStatus === 'paid';
        }
        return true;
    }
}
