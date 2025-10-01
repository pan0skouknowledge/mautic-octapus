<?php

namespace MauticPlugin\MauticOctapusBundle\EventListener;

use Mautic\LeadBundle\Event\ContactIdentificationEvent;
use Mautic\LeadBundle\LeadEvents;
use MauticPlugin\MauticOctapusBundle\Entity\Stat;
use MauticPlugin\MauticOctapusBundle\Entity\StatRepository;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class TrackingSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private StatRepository $statRepository,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::ON_CLICKTHROUGH_IDENTIFICATION => ['onIdentifyContact', 0],
        ];
    }

    public function onIdentifyContact(ContactIdentificationEvent $event): void
    {
        $clickthrough = $event->getClickthrough();

        if (empty($clickthrough['channel']['octapus']) && empty($clickthrough['stat'])) {
            return;
        }

        /** @var Stat $stat */
        $stat = $this->statRepository->findOneBy(['trackingHash' => $clickthrough['stat']]);
        if (!$stat) return;

        if ($stat->getMessage() && (int) $stat->getMessage()->getId() !== (int) $clickthrough['channel']['octapus']) {
            return;
        }

        if (!$contact = $stat->getLead()) return;

        $event->setIdentifiedContact($contact, 'octapus');
    }
}
