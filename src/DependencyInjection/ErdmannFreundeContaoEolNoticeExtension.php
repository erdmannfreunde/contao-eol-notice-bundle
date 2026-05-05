<?php

declare(strict_types=1);

namespace ErdmannFreunde\ContaoEolNoticeBundle\DependencyInjection;

use ErdmannFreunde\ContaoEolNoticeBundle\EventListener\SystemMessageListener;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class ErdmannFreundeContaoEolNoticeExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__.'/../Resources/config')
        );
        $loader->load('services.yaml');

        // Konfiguration direkt am Service-Definition setzen, damit die Message-Templates
        // nicht durch die Symfony-Parameter-Auflösung (%placeholder%) laufen.
        $definition = $container->getDefinition(SystemMessageListener::class);
        $definition->setArgument(2, $config['enabled']);
        $definition->setArgument(3, $config['warn_before_days']);
        $definition->setArgument(4, $config['show_to']);
        $definition->setArgument(5, $config['eol_dates']);
        // %-Zeichen in den Message-Templates escapen, damit Symfony die Platzhalter
        // (%version%, %eol_date%, %days%) nicht als Container-Parameter auflösen will.
        $definition->setArgument(6, str_replace('%', '%%', $config['message_eol']));
        $definition->setArgument(7, str_replace('%', '%%', $config['message_warning']));
    }

    public function getAlias(): string
    {
        return 'erdmannfreunde_contao_eol_notice';
    }
}
