<?php

declare(strict_types=1);

namespace ChrisKelemba\EventCalendar\Tests;

use ChrisKelemba\EventCalendar\CalendarEvent;
use ChrisKelemba\EventCalendar\CalendarInvite;
use ChrisKelemba\EventCalendar\GoogleCalendarLinkGenerator;
use ChrisKelemba\EventCalendar\IcsGenerator;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class CalendarInviteTest extends TestCase
{
    public function test_google_calendar_link_contains_expected_values(): void
    {
        $event = CalendarEvent::fromStrings(
            'Sprint Review',
            '2026-04-21 09:00:00',
            '2026-04-21 10:00:00',
            'Discuss release status',
            'Nairobi',
            'Africa/Nairobi'
        );

        $link = (new GoogleCalendarLinkGenerator())->generate($event);

        self::assertStringContainsString('action=TEMPLATE', $link);
        self::assertStringContainsString('text=Sprint+Review', $link);
        self::assertStringContainsString('dates=20260421T060000Z%2F20260421T070000Z', $link);
        self::assertStringContainsString('details=Discuss+release+status', $link);
        self::assertStringContainsString('location=Nairobi', $link);
    }

    public function test_ics_output_is_generated_in_utc_and_escaped(): void
    {
        $event = CalendarEvent::fromStrings(
            'Planning, Review',
            '2026-04-21 09:00:00',
            '2026-04-21 10:00:00',
            "Line one\nLine two",
            'HQ; Room 1',
            'Africa/Nairobi'
        );

        $ics = (new IcsGenerator('prod-id', 'REQUEST', 'example.com'))->generate(
            $event,
            'fixed@example.com',
            new DateTimeImmutable('2026-04-20 12:00:00 UTC')
        );

        self::assertStringContainsString("UID:fixed@example.com\r\n", $ics);
        self::assertStringContainsString("DTSTAMP:20260420T120000Z\r\n", $ics);
        self::assertStringContainsString("DTSTART:20260421T060000Z\r\n", $ics);
        self::assertStringContainsString("DTEND:20260421T070000Z\r\n", $ics);
        self::assertStringContainsString("SUMMARY:Planning\\, Review\r\n", $ics);
        self::assertStringContainsString("DESCRIPTION:Line one\\nLine two\r\n", $ics);
        self::assertStringContainsString("LOCATION:HQ\\; Room 1\r\n", $ics);
    }

    public function test_facade_returns_both_formats(): void
    {
        $event = CalendarEvent::fromStrings(
            'Demo',
            '2026-04-21 13:00:00',
            '2026-04-21 14:00:00'
        );

        $invite = new CalendarInvite();

        self::assertStringContainsString('calendar.google.com', $invite->googleLink($event));
        self::assertStringContainsString('BEGIN:VCALENDAR', $invite->ics($event));
    }

    public function test_invite_can_be_created_directly_from_strings(): void
    {
        $invite = CalendarInvite::fromStrings(
            'Friday Class',
            '2026-04-24 09:00:00',
            '2026-04-24 11:00:00',
            'Live online classroom session',
            'Zoom',
            'Africa/Nairobi'
        );

        self::assertSame('Friday Class', $invite->event()->title());
        self::assertStringContainsString('calendar.google.com', $invite->googleLink());
        self::assertStringContainsString('BEGIN:VCALENDAR', $invite->ics());
        self::assertSame('friday-class.ics', $invite->icsFilename());
    }
}
