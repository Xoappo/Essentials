<?php

namespace xoapp\essentials\factory;

use pocketmine\utils\Config;
use xoapp\essentials\config\DataCreator;
use xoapp\essentials\object\CustomWarp;
use xoapp\essentials\utils\DirNames;
use xoapp\essentials\utils\Logger;
use xoapp\essentials\utils\StringUtils;

class WarpFactory
{
    /** @var CustomWarp[] */
    private static array $warps = [];

    private static ?DataCreator $creator = null;

    public static function initialize(): void
    {
        self::$creator = new DataCreator([DirNames::main(), "warps.json"], Config::JSON);

        foreach (self::$creator->getAll(true) as $key => $data) {
            self::$warps[$key] = new CustomWarp($key, $data['permission'], $data['lastUsage'], $data['usages'], StringUtils::posFromString($data['location']));
        }

        Logger::info("Loaded warps: {warps}", ['warps' => count(self::$warps)]);
    }

    public static function make(CustomWarp $warp): void
    {
        self::$warps[$warp->getName()] = $warp;
    }

    public static function get(string $name): ?CustomWarp
    {
        return self::$warps[$name] ?? null;
    }

    public static function getAll(): array
    {
        return self::$warps;
    }

    public static function delete(string $name): void
    {
        unset(self::$warps[$name]);
    }

    public static function close(): void
    {
        self::$creator->setAll(array_map(fn(CustomWarp $warp) => $warp->toArray(), self::$warps));
    }
}
