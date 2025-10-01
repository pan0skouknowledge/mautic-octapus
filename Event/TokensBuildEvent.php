<?php

namespace Mautic\MauticOctapusBundle\Event;

use Symfony\Contracts\EventDispatcher\Event;

class TokensBuildEvent extends Event
{
    public function __construct(private array $tokens) {}

    public function getTokens(): array
    {
        return $this->tokens;
    }

    public function setTokens(array $tokens): void
    {
        $this->tokens = $tokens;
    }
}
