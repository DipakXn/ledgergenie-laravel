<?php

namespace App\Services\Calendly;

use RuntimeException;

class CalendlyBookingException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $status = 422,
    ) {
        parent::__construct($message);
    }
}
