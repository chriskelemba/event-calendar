<?php

declare(strict_types=1);

namespace ChrisKelemba\EventCalendar;

final class CalendarInvite
{
    public function __construct(
        private ?CalendarEvent $event = null,
        private ?GoogleCalendarLinkGenerator $googleCalendar = null,
        private ?IcsGenerator $ics = null
    ) {
        $this->googleCalendar ??= new GoogleCalendarLinkGenerator();
        $this->ics ??= new IcsGenerator();
    }

    public static function fromEvent(CalendarEvent $event): self
    {
        return new self($event);
    }

    public static function fromStrings(
        string $title,
        string $startAt,
        string $endAt,
        ?string $description = null,
        ?string $location = null,
        string $timezone = 'UTC'
    ): self {
        return new self(
            CalendarEvent::fromStrings(
                $title,
                $startAt,
                $endAt,
                $description,
                $location,
                $timezone
            )
        );
    }

    public function event(): CalendarEvent
    {
        if ($this->event === null) {
            throw new \LogicException('No event has been attached to this invite.');
        }

        return $this->event;
    }

    public function googleLink(?CalendarEvent $event = null): string
    {
        return $this->googleCalendar->generate($event ?? $this->event());
    }

    public function ics(?CalendarEvent $event = null): string
    {
        return $this->ics->generate($event ?? $this->event());
    }

    public function icsFilename(string $fallback = 'calendar-invite'): string
    {
        $title = trim($this->event()->title());
        $slug = strtolower((string) preg_replace('/[^a-z0-9]+/i', '-', $title));
        $slug = trim($slug, '-');

        return ($slug !== '' ? $slug : $fallback) . '.ics';
    }
}
