<?php

namespace Mautic\MauticOctapusBundle\Event;

use Mautic\CoreBundle\Event\CommonEvent;
use Mautic\MauticOctapusBundle\Entity\Sms;

class SmsEvent extends CommonEvent
{
    public function __construct(Sms $sms, bool $isNew = false)
    {
        $this->entity = $sms;
        $this->isNew  = $isNew;
    }

    public function getSms(): Sms
    {
        return $this->entity;
    }

    public function setSms(Sms $sms): void
    {
        $this->entity = $sms;
    }
}
