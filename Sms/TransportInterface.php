<?php

namespace Mautic\MauticOctapusBundle\Sms;

use Mautic\LeadBundle\Entity\Lead;
use Mautic\MauticOctapusBundle\Entity\OctapusStat;

interface TransportInterface
{
    /**
     * Send an SMS or Viber message.
     *
     * @param Lead   $lead
     * @param string $content
     * @param Stat|null $stat
     *
     * @return bool
     */
    public function sendSms(Lead $lead, string $content, Stat $stat = null);
}
