<?php

namespace MauticPlugin\MauticOctapusBundle\Integration;

use Mautic\PluginBundle\Integration\AbstractIntegration;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class YobotoIntegration extends AbstractIntegration
{
    protected bool $coreIntegration = true;

    public function getName(): string
    {
        return 'Yoboto';
    }

    public function getIcon(): string
    {
        return 'plugins/MauticYobotoBundle/Assets/img/yoboto.png';
    }

    public function getSecretKeys(): array
    {
        return ['api_key', 'api_secret'];
    }

    public function getRequiredKeyFields(): array
    {
        return [
            'api_key'    => 'mautic.yoboto.config.form.api_key',
            'api_secret' => 'mautic.yoboto.config.form.api_secret',
        ];
    }

    public function getAuthenticationType(): string
    {
        return 'none';
    }

    public function appendToForm(&$builder, $data, $formArea): void
    {
        if ('features' === $formArea) {
            $builder->add('frequency_number', NumberType::class, [
                'scale'      => 0,
                'label'      => 'mautic.yoboto.list.frequency.number',
                'label_attr' => ['class' => 'control-label'],
                'required'   => false,
                'attr'       => ['class' => 'form-control frequency'],
            ]);

            $builder->add('frequency_time', ChoiceType::class, [
                'choices'    => ['day' => 'DAY', 'week' => 'WEEK', 'month' => 'MONTH'],
                'label'      => 'mautic.lead.list.frequency.times',
                'label_attr' => ['class' => 'control-label'],
                'required'   => false,
                'multiple'   => false,
                'attr'       => ['class' => 'form-control frequency'],
            ]);
        }
    }
}
