<?php

namespace xoapp\essentials\commands;

use Override;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\lang\Translatable;
use pocketmine\player\Player;

class EssentialsCommand extends Command
{
    public function __construct(string $name, string $permission, array $aliases = [])
    {
        parent::__construct($name);
        $this->setAliases($aliases);
        $this->setPermission($permission);
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): void {}
}
