<?php

namespace Mautic\MauticOctapusBundle\Callback;

use Mautic\SmsBundle\Exception\CallbackHandlerNotFound;

class HandlerContainer
{
    /**
     * @var CallbackInterface[]
     */
    private array $handlers = [];

    public function registerHandler(CallbackInterface $handler): void
    {
        $this->handlers[$handler->getTransportName()] = $handler;
    }

    /**
     * @throws CallbackHandlerNotFound
     */
    public function getHandler(string $transportName): CallbackInterface
    {
        if (!isset($this->handlers[$transportName])) {
            throw new CallbackHandlerNotFound("$transportName has not been registered");
        }

        return $this->handlers[$transportName];
    }
}
