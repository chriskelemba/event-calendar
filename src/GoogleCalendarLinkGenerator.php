<?php

declare(strict_types=1);

namespace ChrisKelemba\EventCalendar;

use DateTimeImmutable;
use DateTimeZone;

final class GoogleCalendarLinkGenerator
{
    public function generate(CalendarEvent $event): string
    {
        $params = [
            'action' => 'TEMPLATE',
            'text' => $event->title(),
            'dates' => $this->formatUtc($event->startAt()) . '/' . $this->formatUtc($event->endAt()),
            'details' => $event->description() ?? '',
            'location' => $event->location() ?? '',
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }

    private function formatUtc(DateTimeImmutable $dateTime): string
    {
        return $dateTime
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Ymd\THis\Z');
    }
}
