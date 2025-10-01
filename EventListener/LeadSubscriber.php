<?php

namespace MauticPlugin\MauticOctapusBundle\EventListener;

use Doctrine\ORM\EntityManager;
use Mautic\LeadBundle\Event\LeadTimelineEvent;
use Mautic\LeadBundle\LeadEvents;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TranslatorInterface $translator,
        private RouterInterface $router,
        private EntityManager $em,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::TIMELINE_ON_GENERATE => ['onTimelineGenerate', 0],
        ];
    }

    public function onTimelineGenerate(LeadTimelineEvent $event): void
    {
        $this->addMessageEvents($event, 'sent');
        $this->addMessageEvents($event, 'failed');
    }

    protected function addMessageEvents(LeadTimelineEvent $event, string $state)
    {
        $eventTypeKey  = 'octapus.'.$state;
        $eventTypeName = $this->translator->trans('octapus.timeline.status.'.$state);
        $event->addEventType($eventTypeKey, $eventTypeName);
        $event->addSerializerGroup('messageList');

        if (!$event->isApplicable($eventTypeKey)) {
            return;
        }

        /** @var \MauticPlugin\MauticOctapusBundle\Entity\StatRepository $statRepository */
        $statRepository        = $this->em->getRepository(\MauticPlugin\MauticOctapusBundle\Entity\Stat::class);
        $queryOptions          = $event->getQueryOptions();
        $queryOptions['state'] = $state;
        $stats                 = $statRepository->getLeadStats($event->getLeadId(), $queryOptions);

        $event->addToCounter($eventTypeKey, $stats);

        if (!$event->isEngagementCount()) {
            foreach ($stats['results'] as $stat) {
                $label = !empty($stat['message_name']) ? $stat['message_name'] : $th_]()_]()
