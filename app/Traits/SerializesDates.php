<?php

namespace App\Traits;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

trait SerializesDates
{
    protected function serializeDate(DateTimeInterface $date): string
    {
        return DateTimeImmutable::createFromInterface($date)
            ->setTimezone(new DateTimeZone(config('app.timezone', 'Asia/Shanghai')))
            ->format('Y-m-d H:i:s');
    }
}
