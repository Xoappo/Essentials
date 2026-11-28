<?php

namespace xoapp\essentials;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;
use xoapp\essentials\commands\common\FeedCommand;
use xoapp\essentials\commands\common\FlyCommand;
use xoapp\essentials\commands\common\GamemodeCommand;
use xoapp\essentials\commands\common\HealCommand;
use xoapp\essentials\commands\common\NightVisionCommand;
use xoapp\essentials\commands\common\TpaCommand;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\commands\homes\HomeCommand;
use xoapp\essentials\commands\warps\WarpCommand;
use xoapp\essentials\config\DataCreator;
use xoapp\essentials\factory\LanguageFactory;
use xoapp\essentials\factory\SessionFactory;
use xoapp\essentials\factory\TpaFactory;
use xoapp\essentials\factory\WarpFactory;
use xoapp\essentials\listener\SessionListener;
use xoapp\essentials\task\TpaTask;
use xoapp\essentials\utils\Logger;
use xoapp\essentials\utils\TaskUtils;

class Loader extends PluginBase
{
    use SingletonTrait {
        setInstance as private;
        reset as private;
    }

    protected function onEnable(): void
    {
        self::setInstance($this);

        foreach ($this->getResources() as $path => $info) {
            if (!str_starts_with($path, "languages/") || !str_ends_with($path, ".yml")) {
                continue;
            }

            $this->saveResource($path);
            Logger::info("Lang Registered : {lang_name}", ['lang_name' => basename($path, '.yml')]);
        }

        $this->saveDefaultConfig();
        $this->getServer()->getPluginManager()->registerEvents(new SessionListener(), $this);
        $this->commands();

        TaskUtils::delayedTask(fn() => SessionFactory::update(), (20 * 20));
        TaskUtils::repeatingTask(new TpaTask(), 20);

        LanguageFactory::initialize();
        WarpFactory::initialize();
    }

    protected function onDisable(): void
    {
        TpaFactory::close();
        SessionFactory::close();
    }

    public function getConfigData(string $name, mixed $default = null): mixed
    {
        return $this->getConfig()->get($name, $default);
    }

    private function commands(): void
    {
        $commands = [
            new FeedCommand(),
            new FlyCommand(),
            new GamemodeCommand(),
            new HealCommand(),
            new NightVisionCommand(),
            new HomeCommand(),
            new WarpCommand(),
            new TpaCommand()
        ];

        $commandMap = $this->getServer()->getCommandMap();
        array_walk($commands, fn(EssentialsCommand $command) => $commandMap->register($command->getLabel(), $command));
    }
}
