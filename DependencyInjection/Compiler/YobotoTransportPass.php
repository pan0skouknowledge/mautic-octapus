<?php

namespace MauticPlugin\MauticOctapusBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class YobotoTransportPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->has('mautic.sms.transport_chain')) {
            return;
        }

        $definition = $container->getDefinition('mautic.sms.transport_chain');

        // Register t? Yoboto transport
        if ($container->has('mautic.sms.transport.yoboto')) {
            $definition->addMethodCall('addTransport', [
                'mautic.sms.transport.yoboto',
                new Reference('mautic.sms.transport.yoboto'),
                'yoboto',
                'yoboto',
            ]);
        }
    }
}
