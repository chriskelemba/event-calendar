<?php

declare(strict_types=1);

namespace ChrisKelemba\EventCalendar;

use DateTimeImmutable;
use DateTimeZone;

final class IcsGenerator
{
    public function __construct(
        private string $productIdentifier = '-//Calendar Event Package//Schedule Event//EN',
        private string $calendarMethod = 'REQUEST',
        private string $uidDomain = 'localhost'
    ) {
    }

    public function generate(
        CalendarEvent $event,
        ?string $uid = null,
        ?DateTimeImmutable $dtStamp = null
    ): string {
        $uid ??= sprintf('%s@%s', uniqid('event_', true), $this->uidDomain);
        $dtStamp ??= new DateTimeImmutable('now', new DateTimeZone('UTC'));

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:' . $this->escapeText($this->productIdentifier),
            'CALSCALE:GREGORIAN',
            'METHOD:' . $this->calendarMethod,
            'BEGIN:VEVENT',
            'UID:' . $uid,
            'DTSTAMP:' . $this->formatUtc($dtStamp),
            'DTSTART:' . $this->formatUtc($event->startAt()),
            'DTEND:' . $this->formatUtc($event->endAt()),
            'SUMMARY:' . $this->escapeText($event->title()),
            'DESCRIPTION:' . $this->escapeText($event->description() ?? ''),
            'LOCATION:' . $this->escapeText($event->location() ?? ''),
            'STATUS:CONFIRMED',
            'SEQUENCE:0',
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]);
    }

    private function formatUtc(DateTimeImmutable $dateTime): string
    {
        return $dateTime
            ->setTimezone(new DateTimeZone('UTC'))
            ->format('Ymd\THis\Z');
    }

    private function escapeText(string $value): string
    {
        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace(';', '\;', $value);
        $value = str_replace(',', '\,', $value);

        return (string) preg_replace("/(\r\n|\r|\n)/", '\\n', $value);
    }
}
