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
        return array_map(fn (string $key) => "{" . $key . "}", array_keys($replacements));
    }

    public static function posToString(mixed $position): ?string
    {
        if (!$position instanceof Position) {
            Logger::error("Invalid position to deserealize");
            return null;
        }

        $x = $position->getX();
        $y = $position->getY();
        $z = $position->getZ();

        $world = $position->getWorld()->getFolderName();

        $yaw = null;
        $pitch = null;

        if ($position instanceof Location) {
            $yaw = $position->getYaw();
            $pitch = $position->getPitch();
        }

        return implode(":", [$x, $y, $z, $world, $yaw, $pitch]);
    }

    public static function posFromString(string $data): Position|Location|null
    {
        $data = explode(":", $data);

        $x = $data[0];
        $y = $data[1];
        $z = $data[2];

        $world = Server::getInstance()->getWorldManager()->getWorldByName($data[3]);

        $yaw = $data[4];
        $pitch = $data[5];

        if ($yaw == null && $pitch == null) {
            return new Position($x, $y, $z, $world);
        }

        return new Location($x. $y, $z, $world, $yaw, $pitch);
    }
}
