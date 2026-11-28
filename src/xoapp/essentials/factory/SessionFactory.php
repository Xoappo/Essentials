<?php

namespace xoapp\essentials\factory;

use pocketmine\player\Player;
use xoapp\essentials\session\Session;

class SessionFactory
{
    /** @var Session[] */
    private static array $sessions = [];

    public static function create(Player $player): void
    {
        self::$sessions[$player->getName()] = new Session($player->getName());
    }

    public static function get(string $name): ?Session
    {
        return self::$sessions[$name] ?? null;
    }

    public static function delete(string $name): void
    {
        if (($session = self::get($name)) !== null) {
            $session->close();
        }

        unset(self::$sessions[$name]);
    }

    public static function update(): void
    {
        foreach (self::$sessions as $session) $session->update();
    }

    public static function close(): void
    {
        foreach (self::$sessions as $session) $session->close();
    }
}
