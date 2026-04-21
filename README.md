# Event Calendar

Pure PHP helpers for scheduling an event and exporting it as:

- a Google Calendar link
- an `.ics` file for Apple Calendar, Outlook, Google Calendar imports, and similar apps

The package has no Laravel, Yii, Symfony, or framework dependency, so it can be used in raw PHP or inside any PHP framework.

## Installation

```bash
composer require chriskelemba/event-calendar
```

If you are developing it locally first:

```bash
cd /Users/Chris/Desktop/event-calendar
composer install
composer test
```

## Basic usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use ChrisKelemba\EventCalendar\CalendarEvent;
use ChrisKelemba\EventCalendar\CalendarInvite;

$event = CalendarEvent::fromStrings(
    title: 'Project Kickoff',
    startAt: '2026-04-25 09:00:00',
    endAt: '2026-04-25 10:00:00',
    description: 'Initial planning session with the team',
    location: 'Nairobi Office',
    timezone: 'Africa/Nairobi',
);

$invite = new CalendarInvite();

$googleLink = $invite->googleLink($event);
$icsContent = $invite->ics($event);

file_put_contents(__DIR__ . '/kickoff.ics', $icsContent);
echo $googleLink;
```

## Raw PHP download example

```php
<?php

use ChrisKelemba\EventCalendar\CalendarEvent;
use ChrisKelemba\EventCalendar\IcsGenerator;

$event = CalendarEvent::fromStrings(
    'Board Meeting',
    '2026-04-30 14:00:00',
    '2026-04-30 15:00:00',
    'Quarterly business review',
    'Conference Room',
    'Africa/Nairobi'
);

$ics = (new IcsGenerator())->generate($event);

header('Content-Type: text/calendar; charset=UTF-8; method=REQUEST');
header('Content-Disposition: attachment; filename="board-meeting.ics"');

echo $ics;
```

## Laravel / Yii / other frameworks

Create the `CalendarEvent` from your request, DTO, model, or form object, then:

- use `GoogleCalendarLinkGenerator` if you only need a redirect URL
- use `IcsGenerator` if you want to attach or download an `.ics` file
- use `CalendarInvite` if you want both

Example flow:

```php
use ChrisKelemba\EventCalendar\CalendarEvent;
use ChrisKelemba\EventCalendar\CalendarInvite;

$event = CalendarEvent::fromStrings(
    $data['title'],
    $data['start_at'],
    $data['end_at'],
    $data['description'] ?? null,
    $data['location'] ?? null,
    $data['timezone'] ?? 'UTC',
);

$invite = new CalendarInvite();

$googleLink = $invite->googleLink($event);
$icsContent = $invite->ics($event);
```

## Package structure

- `CalendarEvent`: immutable event data object with validation
- `GoogleCalendarLinkGenerator`: builds Google Calendar template URLs
- `IcsGenerator`: creates RFC-5545 style calendar content
- `CalendarInvite`: tiny convenience wrapper for both outputs
