<?php

namespace Tests\Unit;

use App\Support\RentalEstimate;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RentalEstimateTest extends TestCase
{
    public function test_partial_day_rounds_up_and_refundable_deposit_is_not_part_of_rental_total(): void
    {
        $estimate = RentalEstimate::between(
            new DateTimeImmutable('2030-07-10 10:00:00'),
            new DateTimeImmutable('2030-07-11 10:01:00'),
            5000,
            1800,
        );

        $this->assertSame(2, $estimate['days']);
        $this->assertSame(10000.0, $estimate['vehicle_subtotal']);
        $this->assertSame(3600.0, $estimate['driver_fee']);
        $this->assertSame(13600.0, $estimate['rental_total']);
    }

    public function test_return_must_follow_pickup(): void
    {
        $this->expectException(InvalidArgumentException::class);
        RentalEstimate::between(
            new DateTimeImmutable('2030-07-11 10:00:00'),
            new DateTimeImmutable('2030-07-10 10:00:00'),
            5000,
        );
    }
}
