<?php

namespace MauticPlugin\MauticOctapusBundle\EventListener;

use Mautic\CampaignBundle\CampaignEvents;
use Mautic\CampaignBundle\Event\CampaignBuilderEvent;
use Mautic\CampaignBundle\Event\CampaignExecutionEvent;
use MauticPlugin\MauticOctapusBundle\Form\Type\MessageSendType;
use MauticPlugin\MauticOctapusBundle\Model\MessageModel;
use MauticPlugin\MauticOctapusBundle\OctapusEvents;
use MauticPlugin\MauticOctapusBundle\Sms\TransportChain;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class CampaignSendSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private MessageModel $messageModel,
        private TransportChain $transportChain,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            CampaignEvents::CAMPAIGN_ON_BUILD       => ['onCampaignBuild', 0],
            OctapusEvents::ON_CAMPAIGN_TRIGGER_ACTION => ['onCampaignTriggerAction', 0],
        ];
    }

    public function onCampaignBuild(CampaignBuilderEvent $event): void
    {
        if (count($this->transportChain->getEnabledTransports()) > 0) {
            $event->addAction(
                'octapus.send_message',
                [
                    'label'            => 'octapus.campaign.send_message',
                    'description'      => 'octapus.campaign.send_message.tooltip',
                    'eventName'        => OctapusEvents::ON_CAMPAIGN_TRIGGER_ACTION,
                    'formType'         => MessageSendType::class,
                    'formTypeOptions'  => ['update_select' => 'campaignevent_properties_message'],
                    'formTheme'        => '@MauticOctapus/FormTheme/MessageSendList/messagesend_list_row.html.twig',
                    'channel'          => 'octapus',
                    'channelIdField'   => 'octapus',
                ]
            );
        }
    }

    public function onCampaignTriggerAction(CampaignExecutionEvent $event): void
    {
        $lead      = $event->getLead();
        $messageId = (int) $event->getConfig()['message'];
        $message   = $this->messageModel->getEntity($messageId);

        if (!$message) {
            $event->setFailed('octapus.campaign.failed.missing_entity');
            return;
        }

        if (!$message->isPublished()) {
            $event->setFailed('octapus.campaign.failed.unpublished');
            return;
        }

        $result = $this->messageModel->sendMessage($message, $lead, ['channel' => ['campaign.event', $event->getEvent()['id']]])[$lead->getId()];

        if ('Authenticate' === $result['status']) {
            $event->setResult(false);
            return;
        }

        if (!empty($result['sent'])) {
            $event->setChannel('octapus', $message->getId());
            $event->setResult($result);
        } else {
            $result['failed'] = true;
            $result['reason'] = $result['status'];
            $event->setResult($result);
        }
    }
}
