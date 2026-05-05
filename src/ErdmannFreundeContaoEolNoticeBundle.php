<?php

declare(strict_types=1);

namespace ErdmannFreunde\ContaoEolNoticeBundle;

use ErdmannFreunde\ContaoEolNoticeBundle\DependencyInjection\ErdmannFreundeContaoEolNoticeExtension;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class ErdmannFreundeContaoEolNoticeBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function getContainerExtension(): ErdmannFreundeContaoEolNoticeExtension
    {
        return new ErdmannFreundeContaoEolNoticeExtension();
    }
}
