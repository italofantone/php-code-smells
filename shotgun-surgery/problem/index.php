<?php

declare(strict_types=1);

final class Booking
{
    public function __construct(
        public readonly string $code,
        public readonly int $total,
        public readonly DateTimeImmutable $startsAt,
    ) {
    }
}

function refund(Booking $booking, DateTimeImmutable $canceledAt): int
{
    $secondsUntilStart = $booking->startsAt->getTimestamp() - $canceledAt->getTimestamp();

    if ($secondsUntilStart >= 86400) {
        $percent = 0;
    } elseif ($secondsUntilStart >= 7200) {
        $percent = 10;
    } else {
        $percent = 20;
    }

    $fee = $booking->total * $percent / 100;

    return (int) ($booking->total - $fee);
}

function cancellationFee(Booking $booking, DateTimeImmutable $canceledAt): int
{
    $secondsUntilStart = $booking->startsAt->getTimestamp() - $canceledAt->getTimestamp();

    if ($secondsUntilStart >= 86400) {
        $percent = 0;
    } elseif ($secondsUntilStart >= 7200) {
        $percent = 10;
    } else {
        $percent = 20;
    }

    return (int) ($booking->total * $percent / 100);
}

function cancellationDescription(Booking $booking, DateTimeImmutable $canceledAt): string
{
    $secondsUntilStart = $booking->startsAt->getTimestamp() - $canceledAt->getTimestamp();

    if ($secondsUntilStart >= 86400) {
        return 'No cancellation fee';
    } elseif ($secondsUntilStart >= 7200) {
        return '10% cancellation fee';
    }
    
    return '20% cancellation fee';
}

$booking = new Booking(
    code: 'ROOM-101-F',
    total: 80,
    startsAt: new DateTimeImmutable('2026-12-01 12:00:00')
);

$canceledAt = new DateTimeImmutable('2026-12-01 11:30:00');

$refund = refund($booking, $canceledAt);
$fee = cancellationFee($booking, $canceledAt);
$description = cancellationDescription($booking, $canceledAt);

printf(
    "Booking: %s\nStarts At: %s, Canceled At: %s\nTotal: %d\n", 
    $booking->code, 
    $booking->startsAt->format('Y-m-d H:i:s'),
    $canceledAt->format('Y-m-d H:i:s'),
    $booking->total
);

printf("%s\n", str_repeat('-', 60));

printf(
    "Refund: %d\nCancellation Fee: %d\nDescription: %s\n",
    $refund,
    $fee,
    $description
);