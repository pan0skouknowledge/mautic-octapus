<?php

namespace MauticPlugin\MauticOctapusBundle;

use Mautic\PluginBundle\Bundle\PluginBundleBase;
use MauticPlugin\MauticOctapusBundle\DependencyInjection\Compiler\YobotoTransportPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class MauticOctapusBundle extends PluginBundleBase
{
    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(
            new OctapusTransportPass(),
            \Symfony\Component\DependencyInjection\Compiler\PassConfig::TYPE_BEFORE_OPTIMIZATION,
            0
        );
    }
}
