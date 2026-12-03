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

final class CancellationPolicy
{
    public function refund(Booking $booking, DateTimeImmutable $canceledAt): int
    {
        return $booking->total - $this->cancellationFee($booking, $canceledAt);
    }

    public function cancellationFee(Booking $booking, DateTimeImmutable $canceledAt): int
    {
        $percent = $this->feePercent($booking, $canceledAt);

        return (int) ($booking->total * $percent / 100);
    }

    public function cancellationDescription(Booking $booking, DateTimeImmutable $canceledAt): string
    {
        return match ($this->feePercent($booking, $canceledAt)) {
            0 => 'No cancellation fee',
            10 => '10% cancellation fee',
            20 => '20% cancellation fee',
        };
    }

    private function feePercent(Booking $booking, DateTimeImmutable $canceledAt): int
    {
        $secondsUntilStart = $booking->startsAt->getTimestamp() - $canceledAt->getTimestamp();

        if ($secondsUntilStart >= 86400) {
            return 0;
        } elseif ($secondsUntilStart >= 7200) {
            return 10;
        }

        return 20;
    }
}

final class CancellationReceipt
{
    public function __construct(
        private readonly CancellationPolicy $policy,
    ) {
    }

    public function generate(Booking $booking, DateTimeImmutable $canceledAt): string
    {
        $refund = $this->policy->refund($booking, $canceledAt);
        $fee = $this->policy->cancellationFee($booking, $canceledAt);
        $description = $this->policy->cancellationDescription($booking, $canceledAt);

        return sprintf(
            "Refund: %d\nCancellation Fee: %d\nDescription: %s\n",
            $refund,
            $fee,
            $description
        );
    }
}

$booking = new Booking(
    code: 'ROOM-101-F',
    total: 80,
    startsAt: new DateTimeImmutable('2026-12-01 12:00:00')
);

$canceledAt = new DateTimeImmutable('2026-12-01 11:30:00');

$policy = new CancellationPolicy();
$receipt = new CancellationReceipt($policy);

printf(
    "Booking: %s\nStarts At: %s, Canceled At: %s\nTotal: %d\n", 
    $booking->code, 
    $booking->startsAt->format('Y-m-d H:i:s'),
    $canceledAt->format('Y-m-d H:i:s'),
    $booking->total
);

printf("%s\n", str_repeat('-', 60));

printf("%s", $receipt->generate($booking, $canceledAt));