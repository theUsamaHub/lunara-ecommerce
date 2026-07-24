<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ShippingRate;
use App\Models\ShippingZone;

class ShippingService
{
    public function getAvailableRates(array $address): \Illuminate\Database\Eloquent\Collection
    {
        $query = ShippingRate::with('zone')
            ->where('is_active', true)
            ->whereHas('zone', function ($q) use ($address) {
                $q->where('is_active', true)
                  ->where('country', $address['country']);

                if (!empty($address['state'])) {
                    $q->where(function ($q2) use ($address) {
                        $q2->whereNull('state')
                           ->orWhere('state', $address['state']);
                    });
                }
            });

        return $query->get();
    }

    public function calculateRate(ShippingRate $rate, float $weight = 0): float
    {
        return match ($rate->type) {
            'free' => 0,
            'flat' => $rate->rate,
            'weight' => $this->calculateWeightBasedRate($rate, $weight),
            default => $rate->rate,
        };
    }

    protected function calculateWeightBasedRate(ShippingRate $rate, float $weight): float
    {
        if ($rate->min_weight && $weight < $rate->min_weight) {
            return 0;
        }

        if ($rate->max_weight && $weight > $rate->max_weight) {
            return PHP_FLOAT_MAX;
        }

        return $rate->rate;
    }

    public function getEstimatedDelivery(ShippingRate $rate): string
    {
        if ($rate->estimated_days_min && $rate->estimated_days_max) {
            $min = now()->addDays($rate->estimated_days_min)->format('M d');
            $max = now()->addDays($rate->estimated_days_max)->format('M d');
            return "{$min} - {$max}";
        }

        return '3-5 business days';
    }

    public function createShipment(Order $order, array $data): \App\Models\OrderShipment
    {
        return $order->shipments()->create([
            'carrier' => $data['carrier'],
            'tracking_number' => $data['tracking_number'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
            'shipped_at' => now(),
            'estimated_delivery' => $data['estimated_delivery'] ?? null,
        ]);
    }
}
