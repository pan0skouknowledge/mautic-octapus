<?php

namespace Mautic\MauticOctapusBundle\Sms;

use Mautic\LeadBundle\Entity\Lead;
use Mautic\PluginBundle\Helper\IntegrationHelper;
use Mautic\MauticOctapusBundle\Entity\OctapusStat;
use Mautic\MauticOctapusBundle\Exception\PrimaryTransportNotEnabledException;

class TransportChain
{
    /**
     * @var TransportInterface[]
     */
    private array $transports = [];

    public function __construct(
        private string $primaryTransport,
        private IntegrationHelper $integrationHelper
    ) {
    }

    public function addTransport(
        string $alias,
        TransportInterface $transport,
        string $translatableAlias,
        string $integrationAlias
    ): self {
        $this->transports[$alias] = [
            'alias'            => $translatableAlias,
            'integrationAlias' => $integrationAlias,
            'service'          => $transport,
        ];

        return $this;
    }

    /**
     * @throws PrimaryTransportNotEnabledException
     */
    public function getPrimaryTransport(): TransportInterface
    {
        $enabled = $this->getEnabledTransports();

        if (count($enabled) === 1) {
            return array_shift($enabled);
        }

        if (count($enabled) === 0) {
            throw new PrimaryTransportNotEnabledException('Primary transport is not enabled');
        }

        if (!array_key_exists($this->primaryTransport, $enabled)) {
            throw new PrimaryTransportNotEnabledException(
                sprintf('Primary transport "%s" is not enabled', $this->primaryTransport)
            );
        }

        return $enabled[$this->primaryTransport];
    }

    public function sendSms(Lead $lead, string $content, Stat $stat = null)
    {
        return $this->getPrimaryTransport()->sendSms($lead, $content, $stat);
    }

    public function getTransports(): array
    {
        return $this->transports;
    }

    public function getTransport(string $alias): TransportInterface
    {
        $enabled = $this->getEnabledTransports();

        if (!isset($enabled[$alias])) {
            throw new PrimaryTransportNotEnabledException("Transport '$alias' is not enabled or does not exist");
        }

        return $enabled[$alias];
    }

    public function getEnabledTransports(): array
    {
        $enabled = [];
        foreach ($this->transports as $alias => $transport) {
            if (!isset($transport['published'])) {
                $integration = $this->integrationHelper->getIntegrationObject($transport['integrationAlias']);
                if (!$integration) {
                    continue;
                }
                $transport['published']   = $integration->getIntegrationSettings()->getIsPublished();
                $this->transports[$alias] = $transport;
            }
            if ($transport['published']) {
                $enabled[$alias] = $transport['service'];
            }
        }

        return $enabled;
    }
}
