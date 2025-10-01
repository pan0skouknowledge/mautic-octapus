<?php

namespace Mautic\MauticOctapusBundle\Exception;

class NumberNotFoundException extends \Exception
{
    private string $number;

    public function __construct(
        string $number,
        string $message = '',
        int $code = 0,
        \Throwable $previous = null,
    ) {
        $this->number = $number;
        if (!$message) {
            $message = "Phone number '{$number}' not found";
        }

        parent::__construct($message, $code, $previous);
    }

    public function getNumber(): string
    {
        return $this->number;
    }
}
