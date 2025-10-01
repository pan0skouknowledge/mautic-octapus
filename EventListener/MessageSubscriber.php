<?php

namespace MauticPlugin\MauticOctapusBundle\EventListener;

use Mautic\CoreBundle\Event\TokenReplacementEvent;
use Mautic\CoreBundle\Helper\CoreParametersHelper;
use Mautic\LeadBundle\Entity\Lead;
use Mautic\PageBundle\Helper\TokenHelper as PageTokenHelper;
use Mautic\AssetBundle\Helper\TokenHelper as AssetTokenHelper;
use MauticPlugin\MauticOctapusBundle\Event\MessageEvent;
use MauticPlugin\MauticOctapusBundle\Helper\MessageHelper;
use MauticPlugin\MauticOctapusBundle\Model\AuditLogModel;
use MauticPlugin\MauticOctapusBundle\Model\TrackableModel;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class MessageSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AuditLogModel $auditLogModel,
        private TrackableModel $trackableModel,
        private PageTokenHelper $pageTokenHelper,
        private AssetTokenHelper $assetTokenHelper,
        private MessageHelper $messageHelper,
        private CoreParametersHelper $coreParametersHelper,
    ) {}

    public static function getSubscribedEvents(): array
    {
        return [
            MessageEvent::POST_SAVE        => ['onPostSave', 0],
            MessageEvent::POST_DELETE      => ['onDelete', 0],
            MessageEvent::TOKEN_REPLACEMENT => ['onTokenReplacement', 0],
        ];
    }

    public function onPostSave(MessageEvent $event): void
    {
        $entity = $event->getMessage();
        if ($details = $event->getChanges()) {
            $log = [
                'bundle'   => 'octapus',
                'object'   => 'message',
                'objectId' => $entity->getId(),
                'action'   => $event->isNew() ? 'create' : 'update',
                'details'  => $details,
            ];
            $this->auditLogModel->writeToLog($log);
        }
    }

    public function onDelete(MessageEvent $event): void
    {
        $entity = $event->getMessage();
        $log = [
            'bundle'   => 'octapus',
            'object'   => 'message',
            'objectId' => $entity->deletedId,
            'action'   => 'delete',
            'details'  => ['name' => $entity->getName()],
        ];
        $this->auditLogModel->writeToLog($log);
    }

    public function onTokenReplacement(TokenReplacementEvent $event): void
    {
        /** @var Lead $lead */
        $lead         = $event->getLead();
        $content      = $event->getContent();
        $clickthrough = $event->getClickthrough();

        if (!$content) {
            return;
        }

        $tokens = array_merge(
            \Mautic\LeadBundle\Helper\TokenHelper::findLeadTokens($content, $lead->getProfileFields()),
            $this->pageTokenHelper->findPageTokens($content, $clickthrough),
            $this->assetTokenHelper->findAssetTokens($content, $clickthrough)
        );

        if (!$this->messageHelper->getDisableTrackableUrls()) {
            [$content, $trackables] = $this->trackableModel->parseContentForTrackables(
                $content,
                $tokens,
                'octapus',
                $clickthrough['channel'][1]
            );

            $shortenEnabled = $this->coreParametersHelper->get('shortener_message_enable', false);

            foreach ($trackables as $token => $trackable) {
                $tokens[$token] = $this->trackableModel->generateTrackableUrl($trackable, $clickthrough, $shortenEnabled);
            }
        }

        $content = str_replace(array_keys($tokens), array_values($tokens), $content);

        foreach ($tokens as $token => $value) {
            $event->addToken($token, $value);
        }

        $event->setContent($content);
    }
}
