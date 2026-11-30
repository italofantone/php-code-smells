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

final class Calendar
{
    public function isBusinessDay(Carbon $date): bool
    {
        $weekday = (int) $date->format('N');        

        return $weekday >= 1 && $weekday <= 5;        
    }
}

final class EventScheduler
{
    public function __construct(private readonly Calendar $calendar)
    {
    }

    public function canSchedule(Carbon $date): bool
    {
        return $this->calendar->isBusinessDay($date);
    }
}

final class MeetingScheduler
{
    public function __construct(private readonly Calendar $calendar)
    {
    }

    public function canSchedule(Carbon $date): bool
    {
        return $this->calendar->isBusinessDay($date);
    }
}

$calendar = new Calendar();
$eventScheduler = new EventScheduler($calendar);
$meetingScheduler = new MeetingScheduler($calendar);

$sunday = new Carbon('2026-09-27');


printf(
    "Can schedule event: %s\n",
    $eventScheduler->canSchedule($sunday) ? 'yes' : 'no'
);

printf(
    "Can schedule meeting: %s\n",
    $meetingScheduler->canSchedule($sunday) ? 'yes' : 'no'
);