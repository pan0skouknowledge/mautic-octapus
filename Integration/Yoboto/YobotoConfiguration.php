<?php

namespace MauticPlugin\MauticOctapusBundle\Helper;

use Mautic\PluginBundle\Helper\IntegrationHelper;
use Symfony\Component\DependencyInjection\Exception\InvalidArgumentException;

class YobotoConfiguration
{
    private ?string $apiKey = null;
    private ?string $apiSecret = null;

    public function __construct(private IntegrationHelper $integrationHelper)
    {
    }

    /**
     * @return string
     */
    public function getApiKey(): string
    {
        $this->setConfiguration();
        return $this->apiKey;
    }

    /**
     * @return string
     */
    public function getApiSecret(): string
    {
        $this->setConfiguration();
        return $this->apiSecret;
    }

    private function setConfiguration(): void
    {
        if ($this->apiKey && $this->apiSecret) {
            return;
        }

        $integration = $this->integrationHelper->getIntegrationObject('Yoboto');

        if (!$integration || !$integration->getIntegrationSettings()->getIsPublished()) {
            throw new InvalidArgumentException('Yoboto integration not configured or not published.');
        }

        $keys = $integration->getDecryptedApiKeys();
        if (empty($keys['api_key']) || empty($keys['api_secret'])) {
            throw new InvalidArgumentException('Yoboto API keys not set.');
        }

        $this->apiKey    = $keys['api_key'];
        $this->apiSecret = $keys['api_secret'];
    }

    /**
     * TODO: ???s??t??µe µ???d? ??a p?a?µat??? ap?st??? SMS st?? Yoboto API.
     */
    public function sendSms(string $number, string $message): bool
    {
        // ?d? µp??e?? ?a ß??e?? cURL ? Guzzle ??a ?a ste??e?? t? SMS
        return true;
    }
}
