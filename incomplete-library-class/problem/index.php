<?php

declare(strict_types=1);

final class Carbon
{
    private readonly DateTimeImmutable $date;

    public function __construct(string $date)
    {
        $this->date = new DateTimeImmutable(
            $date,
            new DateTimeZone('UTC')
        );
    }

    public function format(string $format): string
    {
        return $this->date->format($format);
    }
}

function canScheduleEvent(Carbon $date): bool
{
    $weekday = (int) $date->format('N');

    return $weekday >= 1 && $weekday <= 5;
}

function canScheduleMeeting(Carbon $date): bool
{
    $weekday = (int) $date->format('N');

    return $weekday >= 1 && $weekday <= 5;
}

$sunday = new Carbon('2026-09-27');

printf(
    "Can schedule event: %s\n",
    canScheduleEvent($sunday) ? 'yes' : 'no'
);

printf(
    "Can schedule meeting: %s\n",
    canScheduleMeeting($sunday) ? 'yes' : 'no'
);