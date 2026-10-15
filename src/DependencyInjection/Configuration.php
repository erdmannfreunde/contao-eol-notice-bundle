<?php

declare(strict_types=1);

namespace ErdmannFreunde\ContaoEolNoticeBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('erdmannfreunde_contao_eol_notice');

        $treeBuilder->getRootNode()
            ->children()
                ->booleanNode('enabled')
                    ->defaultTrue()
                    ->info('Aktiviert oder deaktiviert die EOL-Hinweise komplett.')
                ->end()
                ->integerNode('warn_before_days')
                    ->defaultValue(180)
                    ->min(0)
                    ->info('Anzahl Tage vor dem EOL-Datum, ab denen eine Vorwarnung angezeigt wird.')
                ->end()
                ->enumNode('show_to')
                    ->values(['admins', 'all'])
                    ->defaultValue('admins')
                    ->info('Sichtbarkeit der Meldung: "admins" = nur Administratoren, "all" = alle Backend-Benutzer.')
                ->end()
                ->arrayNode('eol_dates')
                    ->info('EOL-Daten je Contao-Version (Schlüssel: "MAJOR.MINOR", Wert: ISO-Datum YYYY-MM-DD).')
                    ->useAttributeAsKey('version')
                    ->scalarPrototype()->end()
                    ->defaultValue([
                        // Quellen: contao.org/de/release-plan
                        // LTS:     3 Jahre Bugfixes + 1 Jahr Security = "EOL" hier = Ende Security-Support
                        // Non-LTS: ~6 Monate Bugfix-Support bis zum nächsten Minor-Release
                        '4.9'  => '2024-02-14', // LTS, EOL erreicht
                        '4.13' => '2026-02-14', // LTS, EOL erreicht
                        '5.0'  => '2023-02-14', // Non-LTS, EOL mit Release 5.1
                        '5.1'  => '2023-08-14', // Non-LTS, EOL mit Release 5.2
                        '5.2'  => '2024-02-14', // Non-LTS, EOL mit Release 5.3
                        '5.3'  => '2028-02-14', // LTS, Security-Support bis 14.02.2028
                        '5.4'  => '2025-02-14', // Non-LTS, EOL mit Release 5.5
                        '5.5'  => '2025-08-14', // Non-LTS, EOL mit Release 5.6
                        '5.6'  => '2026-02-14', // Non-LTS, EOL mit Release 5.7
                        '5.7'  => '2030-02-14', // LTS, Security-Support bis 14.02.2030
                        '6.0'  => '2027-02-14', // Non-LTS, EOL mit Release 6.1
                    ])
                ->end()
                ->scalarNode('message_eol')
                    ->defaultValue(
                        '<p class="tl_error">Achtung: Diese Contao-Installation '
                        .'(Version %version%) hat das Support-Ende am %eol_date% erreicht und '
                        .'erhält keine Sicherheitsupdates mehr.</p>'
                    )
                    ->info('HTML-Meldung nach EOL. Platzhalter: %version%, %eol_date%, %days%')
                ->end()
                ->scalarNode('message_warning')
                    ->defaultValue(
                        '<p class="tl_info">Hinweis: Contao %version% erreicht am '
                        .'%eol_date% das Support-Ende (in %days% Tagen).</p>'
                    )
                    ->info('HTML-Meldung vor EOL (innerhalb der Vorwarnzeit). Platzhalter: %version%, %eol_date%, %days%')
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
