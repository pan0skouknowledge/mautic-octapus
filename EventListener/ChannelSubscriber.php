<?php

namespace MauticPlugin\MauticOctapusBundle\EventListener;

use Mautic\ChannelBundle\ChannelEvents;
use Mautic\ChannelBundle\Event\ChannelEvent;
use Mautic\ChannelBundle\Model\MessageModel;
use Mautic\LeadBundle\Model\LeadModel;
use Mautic\ReportBundle\Model\ReportModel;
use MauticPlugin\MauticOctapusBundle\Form\Type\MessageListType;
use MauticPlugin\MauticOctapusBundle\Sms\TransportChain;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class ChannelSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TransportChain $transportChain,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            ChannelEvents::ADD_CHANNEL => ['onAddChannel', 90],
        ];
    }

    public function onAddChannel(ChannelEvent $event): void
    {
        if (count($this->transportChain->getEnabledTransports()) > 0) {
            $event->addChannel(
                'octapus',
                [
                    MessageModel::CHANNEL_FEATURE => [
                        'campaignAction'             => 'octapus.send_message',
                        'campaignDecisionsSupported' => [
                            'page.pagehit',
                            'asset.download',
                            'form.submit',
                        ],
                        'lookupFormType' => MessageListType::class,
                        'repository'     => \MauticPlugin\MauticOctapusBundle\Entity\Message::class,
                    ],
                    LeadModel::CHANNEL_FEATURE   => [],
                    ReportModel::CHANNEL_FEATURE => [
                        'table' => 'octapus_messages',
                    ],
                ]
            );
        }
    }
}
