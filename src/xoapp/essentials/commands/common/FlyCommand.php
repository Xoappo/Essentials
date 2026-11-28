<?php

namespace xoapp\essentials\commands\common;

use pocketmine\command\CommandSender;
use Override;
use pocketmine\player\Player;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;

class FlyCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("fly", "essentials.command.fly");
    }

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

        $allow = $sender->getAllowFlight();
        $message = $allow ? "fly_success_activated" : "fly_success_deactivated";

        $sender->setAllowFlight(!$allow);
        $sender->setFlying(!$allow);

        $session->sendMessage($message);
    }
}
