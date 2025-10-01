<?php

namespace Mautic\MauticOctapusBundle\Event;

use Mautic\CoreBundle\Event\CommonEvent;
use Mautic\LeadBundle\Entity\Lead;

class SmsSendEvent extends CommonEvent
{
    protected int $smsId;

    public function __construct(
        protected $content,
        protected Lead $lead,
    ) {}

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent($content): void
    {
        $this->content = $content;
    }

    public function getLead(): Lead
    {
        return $this->lead;
    }

    public function setLead(Lead $lead): void
    {
        $this->lead = $lead;
    }

    public function getSmsId(): int
    {
        return $this->smsId;
    }

    public function setSmsId(int $smsId): void
    {
        $this->smsId = $smsId;
    }
}
