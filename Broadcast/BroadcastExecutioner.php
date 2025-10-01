<?php

namespace MauticPlugin\MauticOctapusBundle\Broadcast;

use Mautic\ChannelBundle\Event\ChannelBroadcastEvent;
use Mautic\LeadBundle\Entity\LeadRepository;
use MauticPlugin\MauticOctapusBundle\Sms\YobotoTransport;
use Symfony\Contracts\Translation\TranslatorInterface;

class BroadcastExecutioner
{
    private ?BroadcastResult $result = null;

    public function __construct(
        private YobotoTransport $transport,
        private BroadcastQuery $broadcastQuery,
        private TranslatorInterface $translator,
        private LeadRepository $leadRepository,
    ) {
    }

    public function execute(ChannelBroadcastEvent $event): void
    {
        $smses = $this->broadcastQuery->getPublishedBroadcasts($event->getId());

        foreach ($smses as $sms) {
            $this->result = new BroadcastResult();
            try {
                $this->send($sms);
            } catch (\Exception) {
            }

            $event->setResults(
                sprintf('%s: %s', $this->translator->trans('yoboto.sms.sms'), $sms->getName()),
                $this->result->getSentCount(),
                $this->result->getFailedCount()
            );
        }
    }

    private function send($sms): void
    {
        $contacts = $this->broadcastQuery->getPendingContacts($sms);

        foreach ($contacts as $contact) {
            $sent = $this->transport->sendSms($contact, $sms->getContent());

            if ($sent) {
                $this->result->sent();
            } else {
                $this->result->failed();
            }
        }
    }
}
