<?php

declare(strict_types=1);

namespace ChrisKelemba\EventCalendar;

final class CalendarInvite
{
    public function __construct(
        private ?GoogleCalendarLinkGenerator $googleCalendar = null,
        private ?IcsGenerator $ics = null
    ) {
        $this->googleCalendar ??= new GoogleCalendarLinkGenerator();
        $this->ics ??= new IcsGenerator();
    }

    public function googleLink(CalendarEvent $event): string
    {
        return $this->googleCalendar->generate($event);
    }

    public function ics(CalendarEvent $event): string
    {
        return $this->ics->generate($event);
    }
}
