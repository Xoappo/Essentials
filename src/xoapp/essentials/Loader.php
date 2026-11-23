<?php

namespace xoapp\essential;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use xoapp\essentials\factory\LanguageFactory;
use xoapp\essentials\factory\WarpFactory;

class Loader extends PluginBase
{
    use SingletonTrait {
        setInstance as private;
        reset as private;
    }

    protected function onEnable(): void
    {
        self::setInstance($this);

        foreach (['languages.yml', 'languages/en_US.yml'] as $resource) $this->saveResource($resource);

        LanguageFactory::initialize();
        WarpFactory::initialize();
    }

    protected function onDisable(): void
    {

    }
}
