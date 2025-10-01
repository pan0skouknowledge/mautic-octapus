<?php

namespace Mautic\MauticOctapusBundle\Form\Type;

use Mautic\CoreBundle\Form\Type\EntityLookupType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class SmsListType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'modal_route'         => 'octapus_sms_action',
            'modal_header'        => 'octapus.sms.header.new',
            'model'               => 'sms',
            'model_lookup_method' => 'getLookupResults',
            'lookup_arguments'    => fn (Options $options): array => [
                'type'    => SmsType::class,
                'filter'  => '$data',
                'limit'   => 0,
                'start'   => 0,
                'options' => [
                    'sms_type' => $options['sms_type'],
                ],
            ],
            'ajax_lookup_action' => fn (Options $options): string => 'sms:getLookupChoiceList&'.http_build_query([
                'sms_type' => $options['sms_type'],
            ]),
            'multiple' => true,
            'required' => false,
            'sms_type' => 'template',
        ]);
    }

    public function getParent(): ?string
    {
        return EntityLookupType::class;
    }
}
