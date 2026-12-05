<?php

namespace App\Support;

use DateTimeInterface;
use InvalidArgumentException;

class RentalEstimate
{
    /**
     * @return array{days: int, vehicle_subtotal: float, driver_fee: float, rental_total: float}
     */
    public static function between(
        DateTimeInterface $startsAt,
        DateTimeInterface $endsAt,
        float $dailyRate,
        float $driverDailyRate = 0,
    ): array {
        $seconds = $endsAt->getTimestamp() - $startsAt->getTimestamp();
        if ($seconds <= 0) {
            throw new InvalidArgumentException('The return time must be later than the pick-up time.');
        }

        $days = max(1, (int) ceil($seconds / 86400));
        $vehicleSubtotal = round($dailyRate * $days, 2);
        $driverFee = round($driverDailyRate * $days, 2);

        return [
            'days' => $days,
            'vehicle_subtotal' => $vehicleSubtotal,
            'driver_fee' => $driverFee,
            'rental_total' => $vehicleSubtotal + $driverFee,
        ];
    }
}
