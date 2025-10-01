<?php

namespace MauticPlugin\MauticOctapusBundle\Api;

use Mautic\LeadBundle\Entity\Lead;
use MauticPlugin\MauticOctapusBundle\Helper\OctapusHelper;

/**
 * Concrete class to send SMS + Viber via Omni API
 */
class OmniApi extends AbstractOmniApi
{
    public function __construct(private OctapusHelper $helper)
    {
    }

    public function sendMessage(Lead $lead, string $content, array $options = []): array
    {
        $phone = $lead->getPhoneNumber();
        if (!$phone) {
            return ['error' => 'Lead has no phone number'];
        }

        // options µp??e? ?a pe???aµß??e?: viber_fallback, urls ??p
        return $this->helper->sendMessage($phone, $content, $options);
    }
}
