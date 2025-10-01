<?php

namespace MauticPlugin\MauticOctapusBundle\Security\Permissions;

use Mautic\CoreBundle\Security\Permissions\AbstractPermissions;
use Symfony\Component\Form\FormBuilderInterface;

class YobotoPermissions extends AbstractPermissions
{
    public function __construct($params)
    {
        parent::__construct($params);
        $this->addStandardPermissions('categories');
        $this->addExtendedPermissions('yoboto_sms');
    }

    public function getName(): string
    {
        return 'yoboto';
    }

    public function buildForm(FormBuilderInterface &$builder, array $options, array $data): void
    {
        $this->addStandardFormFields('yoboto', 'categories', $builder, $data);
        $this->addExtendedFormFields('yoboto', 'yoboto_sms', $builder, $data);
    }
}
