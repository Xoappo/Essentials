<?php

namespace xoapp\essentials\commands\common;

use pocketmine\command\CommandSender;
use Override;
use pocketmine\player\GameMode;
use pocketmine\player\Player;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;

class GamemodeCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("gm", "essentials.command.gm");
    }

    #[Override]
    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        if (!$sender instanceof Player) {
            return;
        }

        if (!$this->testPermissionSilent($sender)) {
            return;
        }

        if (($session = SessionFactory::get($sender->getName())) == null) {
            return;
        }

        if (!isset($args[0])) {
            $session->sendMessage("&cUse /gm <0:1:2:3:s:c:a:sp>");
            return;
        }

        if (($gamemode = $this->parseGamemode($args[0])) == null) {
            $session->sendMessage("&cUse /gm <0:1:2:3:s:c:a:sp>");
            return;
        }

        $sender->setGamemode($gamemode);
        $session->sendMessage("gamemode_success", ['gamemode' => $gamemode->getTranslatableName()]);
    }

    private function parseGamemode(string $key): ?GameMode
    {
        return match (strtolower($key)) {
            0, "s" => GameMode::SURVIVAL(),
            1, "c" => GameMode::CREATIVE(),
            2, "a" => GameMode::ADVENTURE(),
            3, "sp" => GameMode::SPECTATOR(),
            default => null
        };
    }
}
