<?php

namespace xoapp\essentials\commands\common;

use pocketmine\command\CommandSender;
use Override;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\player\Player;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;

class NightVisionCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("nightVision", "essentials.command.nightVision", ['nv']);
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

        $allow = $session->isNightVision();
        $message = $allow ? "nv_success_deactivated" : "nv_success_activated";

        $session->setNightVision(!$allow);
        $sender->getEffects()->add(new EffectInstance(VanillaEffects::NIGHT_VISION(), null, 0, false));

        $session->sendMessage($message);
    }
}
