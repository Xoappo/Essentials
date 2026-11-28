<?php

namespace xoapp\essentials\utils;

use pocketmine\Server;
use pocketmine\entity\Location;
use pocketmine\world\Position;

class StringUtils
{
    /** @param array<string, string> $replacements */
    public static function formatReplaceKeys(array $replacements = []): array
    {
        return array_map(fn(string $key) => "{" . $key . "}", array_keys($replacements));
    }

    public static function posToString(?Location $location): ?string
    {
        if ($location == null) {
            return null;
        }

        $x = $location->getX();
        $y = $location->getY();
        $z = $location->getZ();

        $world = $location->getWorld()->getFolderName();

        $yaw = $location->getYaw();
        $pitch = $location->getPitch();

        return implode(":", [$x, $y, $z, $world, $yaw, $pitch]);
    }

    public static function posFromString(string $data): ?Location
    {
        $data = explode(":", $data);

        $x = $data[0];
        $y = $data[1];
        $z = $data[2];

        $world = Server::getInstance()->getWorldManager()->getWorldByName($data[3]);

        $yaw = $data[4];
        $pitch = $data[5];

        return new Location($x, $y, $z, $world, $yaw, $pitch);
    }
}
