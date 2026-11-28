<?php

namespace xoapp\essentials\commands\common;

use pocketmine\command\CommandSender;
use Override;
use pocketmine\player\Player;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;

class HealCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("heal", "essentials.command.heal", ['health', 'healing']);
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

        if (!isset($args[0])) {
            $sender->setHealth($sender->getMaxHealth());
            $session->sendMessage("heal_success");
            return;
        }

        $auto = $session->isAutoHealing();
        $message = $auto ? "heal_success_deactivated" : "heal_success_activated";

        $session->setAutoHealing(!$auto);
        $session->sendMessage($message);
    }
}
