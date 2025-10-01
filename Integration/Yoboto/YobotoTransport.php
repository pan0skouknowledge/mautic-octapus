<?php

namespace MauticPlugin\MauticOctapusBundle\Integration;

use Mautic\LeadBundle\Entity\Lead;
use MauticPlugin\MauticOctapusBundle\Helper\YobotoConfiguration;
use Mautic\MauticOctapusBundle\Sms\TransportInterface;
use Psr\Log\LoggerInterface;

class YobotoTransport implements TransportInterface
{
    public function __construct(
        private YobotoConfiguration $configuration,
        private LoggerInterface $logger
    ) {
    }

    /**
     * @param Lead $lead
     * @param string $content
     * @return bool|string
     */
    public function sendSms(Lead $lead, $content)
    {
        $number = $lead->getLeadPhoneNumber();

        if (!$number) {
            return false;
        }

        try {
            $apiKey    = $this->configuration->getApiKey();
            $apiSecret = $this->configuration->getApiSecret();

            // TODO: ed? ?a ?a??se?? t?? Yoboto API ??a ap?st??? SMS
            // p? µ?s? cURL ? Guzzle
            // Example:
            // $response = $this->configuration->sendSms($number, $content);

            return true;
        } catch (\Exception $e) {
            $this->logger->warning($e->getMessage(), ['exception' => $e]);
            return $e->getMessage();
        }
    }
}
