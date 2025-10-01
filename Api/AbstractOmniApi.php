<?php

namespace MauticPlugin\MauticOctapusBundle\Api;

use Mautic\LeadBundle\Entity\Lead;

/**
 * Abstract class for sending messages via Omni API (SMS + Viber)
 */
abstract class AbstractOmniApi
{
    /**
     * Send message to a lead.
     *
     * @param Lead $lead
     * @param string $content
     * @param array $options optional, e.g. ['viber_fallback' => true]
     *
     * @return array Response from API
     */
    abstract public function sendMessage(Lead $lead, string $content, array $options = []): array;

    /**
     * Convert a URL into a trackable link (if needed)
     *
     * @param string $url
     * @param array $clickthrough
     * @return string
     */
    public function convertToTrackedUrl(string $url, array $clickthrough = []): string
    {
        // ?? de? ??e???esa?, ap?? ep?st??fe? t?? ?d?a URL
        return $url;
    }
}
