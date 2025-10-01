<?php

namespace MauticPlugin\MauticOctapusBundle\Helper;

use Doctrine\ORM\EntityManager;
use libphonenumber\PhoneNumberFormat;
use Mautic\CoreBundle\Helper\CoreParametersHelper;
use Mautic\CoreBundle\Helper\PhoneNumberHelper;
use Mautic\LeadBundle\Entity\DoNotContact as DoNotContactEntity;
use Mautic\LeadBundle\Model\DoNotContact;
use Mautic\LeadBundle\Model\LeadModel;
use MauticPlugin\MauticOctapusBundle\Form\Type\ConfigType;
use MauticPlugin\MauticOctapusBundle\Model\YobotoModel;

class SmsHelper
{
    public function __construct(
        protected EntityManager $em,
        protected LeadModel $leadModel,
        protected PhoneNumberHelper $phoneNumberHelper,
        protected YobotoModel $yobotoModel,
        private DoNotContact $doNotContact,
        private CoreParametersHelper $coreParametersHelper,
    ) {
    }

    /**
     * Unsubscribe a number from SMS (Do Not Contact)
     */
    public function unsubscribe($number)
    {
        $number = $this->phoneNumberHelper->format($number, PhoneNumberFormat::E164);

        $repo = $this->em->getRepository(\Mautic\LeadBundle\Entity\Lead::class);

        $args = [
            'filter' => [
                'force' => [
                    [
                        'column' => 'mobile',
                        'expr'   => 'eq',
                        'value'  => $number,
                    ],
                ],
            ],
        ];

        $leads = $repo->getEntities($args);

        if (!empty($leads)) {
            $lead = array_shift($leads);
        } else {
            $args['filter']['force'][0]['column'] = 'phone';
            $leads = $repo->getEntities($args);

            if (!empty($leads)) {
                $lead = array_shift($leads);
            } else {
                return false;
            }
        }

        return $this->doNotContact->addDncForContact(
            $lead->getId(),
            'sms',
            DoNotContactEntity::UNSUBSCRIBED
        );
    }

    public function getDisableTrackableUrls(): bool
    {
        return $this->coreParametersHelper->get(ConfigType::SMS_DISABLE_TRACKABLE_URLS);
    }
}
