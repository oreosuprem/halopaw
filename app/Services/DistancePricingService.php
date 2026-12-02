<?php

namespace App\Services;

use App\Models\ClinicSetting;

class DistancePricingService
{
    public const CLINIC_LAT = -6.391840;
    public const CLINIC_LNG = 106.828210;
    public const MAX_HOMECARE_KM = 25.0;

    public function calculateDistanceKm(float $lat, float $lng): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat - self::CLINIC_LAT);
        $dLng = deg2rad($lng - self::CLINIC_LNG);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad(self::CLINIC_LAT)) * cos(deg2rad($lat))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }

    public function shippingFeeForDistance(?float $lat, ?float $lng): array
    {
        $flat = (int) ClinicSetting::getValue('shipping_flat_fee', '15000');
        if ($lat === null || $lng === null) {
            return ['distance_km' => null, 'fee' => $flat];
        }

        $km = $this->calculateDistanceKm($lat, $lng);
        $extraKm = (int) ceil(max(0, $km - 3));
        $fee = 10000 + ($extraKm * 3000);

        return ['distance_km' => $km, 'fee' => $fee];
    }

    public function homecareTransportFee(?float $lat, ?float $lng): array
    {
        if ($lat === null || $lng === null) {
            return ['distance_km' => null, 'fee' => 0, 'within_radius' => true, 'max_km' => self::MAX_HOMECARE_KM];
        }

        $km = $this->calculateDistanceKm($lat, $lng);
        $extraKm = (int) ceil(max(0, $km - 3));
        $fee = $extraKm * 5000;

        return [
            'distance_km' => $km,
            'fee' => $fee,
            'within_radius' => $km <= self::MAX_HOMECARE_KM,
            'max_km' => self::MAX_HOMECARE_KM,
        ];
    }
}
