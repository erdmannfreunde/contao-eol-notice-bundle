<?php

declare(strict_types=1);

namespace ErdmannFreunde\ContaoEolNoticeBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use ErdmannFreunde\ContaoEolNoticeBundle\ErdmannFreundeContaoEolNoticeBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(ErdmannFreundeContaoEolNoticeBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
