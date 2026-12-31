<?php

namespace App\Services;

use App\Models\CityShippingRate;
use App\Models\CountryShippingRate;
use App\Models\Setting;
use App\Models\StateShippingRate;

class ShippingRateResolver
{
    public function resolve(int $countryId, ?int $stateId = null, ?int $cityId = null): float
    {
        if ($cityId) {
            $cityRate = CityShippingRate::where('city_id', $cityId)->value('rate');
            if ($cityRate !== null) {
                return (float) $cityRate;
            }
        }

        if ($stateId) {
            $stateRate = StateShippingRate::where('state_id', $stateId)->value('rate');
            if ($stateRate !== null) {
                return (float) $stateRate;
            }
        }

        $countryRate = CountryShippingRate::where('country_id', $countryId)->value('rate');
        if ($countryRate !== null) {
            return (float) $countryRate;
        }

        return (float) Setting::getValue('shipping_flat_rate', 0);
    }

    public function resolveTax(int $countryId, ?int $stateId = null, ?int $cityId = null): float
    {
        if ($cityId) {
            $cityTaxRate = CityShippingRate::where('city_id', $cityId)->value('tax_rate');
            if ($cityTaxRate !== null) {
                return (float) $cityTaxRate;
            }
        }

        if ($stateId) {
            $stateTaxRate = StateShippingRate::where('state_id', $stateId)->value('tax_rate');
            if ($stateTaxRate !== null) {
                return (float) $stateTaxRate;
            }
        }

        $countryTaxRate = CountryShippingRate::where('country_id', $countryId)->value('tax_rate');
        if ($countryTaxRate !== null) {
            return (float) $countryTaxRate;
        }

        return (float) Setting::getValue('tax_flat_rate', 0);
    }
}
