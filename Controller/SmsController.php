<?php

namespace MauticPlugin\MauticOctapusBundle\Controller;

use Mautic\CoreBundle\Controller\FormController;
use Mautic\CoreBundle\Factory\PageHelperFactoryInterface;
use Mautic\CoreBundle\Form\Type\DateRangeType;
use Mautic\CoreBundle\Helper\InputHelper;
use Mautic\CoreBundle\Model\AuditLogModel;
use Mautic\LeadBundle\Controller\EntityContactsTrait;
use Mautic\MauticOctapusBundle\Entity\Sms;
use Mautic\MauticOctapusBundle\Model\SmsModel;
use Mautic\MauticOctapusBundle\Sms\TransportChain;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SmsController extends FormController
{
    use EntityContactsTrait;

    protected function getModelName(): string
    {
        return 'sms';
    }

    protected function getDefaultOrderDirection(): string
    {
        return 'DESC';
    }

    // ??e? ?? µ???d?? indexAction, viewAction, newAction, editAction, deleteAction,
    // batchDeleteAction, previewAction, contactsAction µp????? ?a a?t???af??? ap? t? SmsBundle
    // ?a? ?a p??sa?µ?st??? st? namespace MauticOctapusBundle.
}
