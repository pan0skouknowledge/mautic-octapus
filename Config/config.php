<?php

return [
    'services' => [
        'helpers' => [
            'octapus.helper.sms' => [
                'class'     => MauticPlugin\MauticOctapusBundle\Helper\OctapusHelper::class,
                'arguments' => [
                    'doctrine.orm.entity_manager',
                    'mautic.lead.model.lead',
                    'mautic.helper.phone_number',
                    'mautic.sms.model.sms',
                    'mautic.helper.integration',
                    'mautic.lead.model.dnc',
                    'mautic.helper.core_parameters',
                ],
                'alias' => 'octapus_helper',
            ],
        ],
        'other' => [
            'octapus.sms.transport_chain' => [
                'class'     => MauticPlugin\MauticOctapusBundle\Sms\TransportChain::class,
                'arguments' => [
                    '%octapus.sms_transport%',
                    'mautic.helper.integration',
                    'monolog.logger.mautic',
                ],
            ],
            'octapus.sms.callback_handler_container' => [
                'class' => MauticPlugin\MauticOctapusBundle\Callback\HandlerContainer::class,
            ],
        ],
        'integrations' => [
            'mautic.integration.octapus' => [
                'class'     => MauticPlugin\MauticOctapusBundle\Integration\OctapusIntegration::class,
                'arguments' => [
                    'event_dispatcher',
                    'mautic.helper.cache_storage',
                    'doctrine.orm.entity_manager',
                    'request_stack',
                    'router',
                    'translator',
                    'monolog.logger.mautic',
                    'mautic.helper.encryption',
                    'mautic.lead.model.lead',
                    'mautic.lead.model.company',
                    'mautic.helper.paths',
                    'mautic.core.model.notification',
                    'mautic.lead.model.field',
                    'mautic.plugin.model.integration_entity',
                    'mautic.lead.model.dnc',
                    'mautic.lead.field.fields_with_unique_identifier',
                ],
            ],
        ],
    ],
    'routes' => [
        'main' => [
            'octapus_sms_index' => [
                'path'       => '/octapus/sms/{page}',
                'controller' => MauticPlugin\MauticOctapusBundle\Controller\SmsController::indexAction,
            ],
            'octapus_sms_action' => [
                'path'       => '/octapus/sms/{objectAction}/{objectId}',
                'controller' => MauticPlugin\MauticOctapusBundle\Controller\SmsController::executeAction,
            ],
        ],
        'public' => [
            'octapus_sms_callback' => [
                'path'       => '/octapus/sms/callback',
                'controller' => MauticPlugin\MauticOctapusBundle\Controller\ReplyController::callbackAction,
            ],
        ],
        'api' => [
            'octapus_api_smses_send' => [
                'path'       => '/octapus/smses/{id}/contact/{contactId}/send',
                'controller' => MauticPlugin\MauticOctapusBundle\Controller\Api\SmsApiController::sendAction,
            ],
        ],
    ],
    'menu' => [
        'main' => [
            'items' => [
                'octapus.sms.smses' => [
                    'route'  => 'octapus_sms_index',
                    'access' => ['sms:smses:viewown', 'sms:smses:viewother'],
                    'parent' => 'mautic.core.channels',
                    'priority' => 70,
                ],
            ],
        ],
    ],
    'parameters' => [
        'sms_enabled' => false,
        'sms_transport' => 'octapus.sms.transport',
        'sms_api_key' => null,
        'sms_sender'  => 'Octapus',
    ],
];
