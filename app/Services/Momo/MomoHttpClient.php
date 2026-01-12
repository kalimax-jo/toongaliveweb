<?php

namespace App\Services\Momo;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class MomoHttpClient
{
    public static function request(): PendingRequest
    {
        $request = Http::timeout(30)->connectTimeout(10);
        $verify = self::resolveVerifyOption();

        if ($verify !== null) {
            $request = $request->withOptions(['verify' => $verify]);
        }

        return $request;
    }

    private static function resolveVerifyOption(): mixed
    {
        $caBundle = config('services.momo.ca_bundle');
        if (!$caBundle) {
            $defaultBundle = storage_path('app/certs/cacert.pem');
            if (is_file($defaultBundle)) {
                $caBundle = $defaultBundle;
            }
        }

        if ($caBundle) {
            return $caBundle;
        }

        $verifyRaw = config('services.momo.ssl_verify', true);
        if (is_string($verifyRaw)) {
            $filtered = filter_var($verifyRaw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($filtered !== null) {
                return $filtered;
            }
        }

        return $verifyRaw;
    }
}
