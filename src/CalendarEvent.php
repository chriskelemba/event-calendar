<?php

declare(strict_types=1);

namespace ChrisKelemba\EventCalendar;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

final class CalendarEvent
{
    public function __construct(
        private string $title,
        private DateTimeImmutable $startAt,
        private DateTimeImmutable $endAt,
        private ?string $description = null,
        private ?string $location = null
    ) {
        $this->title = trim($this->title);

        if ($this->title === '') {
            throw new InvalidArgumentException('Event title cannot be empty.');
        }

        if ($this->endAt <= $this->startAt) {
            throw new InvalidArgumentException('Event end time must be after the start time.');
        }
    }

    public static function fromStrings(
        string $title,
        string $startAt,
        string $endAt,
        ?string $description = null,
        ?string $location = null,
        string $timezone = 'UTC'
    ): self {
        $tz = new DateTimeZone($timezone);

        return new self(
            $title,
            new DateTimeImmutable($startAt, $tz),
            new DateTimeImmutable($endAt, $tz),
            $description,
            $location
        );
    }

    public function title(): string
    {
        return $this->title;
    }

    public function startAt(): DateTimeImmutable
    {
        return $this->startAt;
    }

    public function endAt(): DateTimeImmutable
    {
        return $this->endAt;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function location(): ?string
    {
        return $this->location;
    }
}
