<?php

namespace xoapp\essentials\commands\common;

use pocketmine\command\CommandSender;
use Override;
use pocketmine\player\Player;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;

class FeedCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("feed", "essentials.command.feed");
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
            $sender->getHungerManager()->setFood($sender->getHungerManager()->getMaxFood());
            $session->sendMessage("feed_success");
            return;
        }

        $auto = $session->isAutoFeed();
        $message = $auto ? "feed_deactivated_auto" : "feed_activated_auto";

        $session->setAutoFeed(!$auto);
        $session->sendMessage($message);
    }
}
