<?php

namespace xoapp\essentials\commands\homes;

use Override;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use xoapp\essentials\Loader;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;
use xoapp\essentials\object\CustomHome;

class HomeCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("homes", "essentials.command.homes", ['home']);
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

        $homes = $session->getHomes();

        if (!isset($args[0])) {
            $session->sendMessage("&cUnknown command Please use /{label} help", ['label', $commandLabel]);
            return;
        }

        if (($home = $session->getHome(strtolower($args[0]))) !== null) {
            $home->tryToTeleport();
            return;
        }

        switch (strtolower($args[0])) {
            case "help": {
                    $lines = array_map(fn(string $line) => TextFormat::colorize($line), [
                        "&l&b|&r Use /{label} list - to see your home list",
                        "&l&b|&r Use /{label} <set:make> <name> - to set new home",
                        "&l&b|&r Use /{label} <delete:rm> <name> - to delete one of your homes",
                        "&l&b|&r Use /{label} <name> - to teleport to your home"
                    ]);

                    $session->sendMessage(implode('\n', $lines), ['label', $commandLabel]);
                    return;
                }

            case "set":
            case "make": {
                    if (!isset($args[1])) {
                        $session->sendMessage("&cUse /{label} {arg} <name>", ['label' => $commandLabel, 'arg' => $args[0]]);
                        return;
                    }

                    if ($session->getHome(strtolower($args[1])) !== null) {
                        $session->sendMessage("&cYou already have a home with this name");
                        return;
                    }

                    $maxHomes = Loader::getInstance()->getConfigData("max_homes", 4);
                    $maxHomes = !is_int($maxHomes) ? 4 : $maxHomes;

                    $homes = count($session->getHomes());

                    if ($homes >= $maxHomes) {
                        $session->sendMessage("home_error_limit", ['limit' => $maxHomes]);
                        return;
                    }

                    $session->setHome(new CustomHome(strtolower($args[1]), $sender->getLocation(), $session));
                    $session->sendMessage("home_success_created", ['home' => ucwords($args[1])]);
                    return;
                }

            case "delete":
            case "rm": {
                    if (!isset($args[1])) {
                        $session->sendMessage("&cUse /{label} {arg} <name>", ['label' => $commandLabel, 'arg' => $args[0]]);
                        return;
                    }

                    if ($session->getHome(strtolower($args[1])) == null) {
                        $session->sendMessage("&cThis home doesn't exists ({home})", ['home' => ucwords($args[1])]);
                        return;
                    }

                    $session->deleteHome(strtolower($args[1]));
                    $session->sendMessage("home_success_deleted", ['home' => ucwords($args[1])]);
                    return;
                }

            case "list": {
                    $homes = $session->getHomes();
                    $list = implode(", ", array_keys($homes));

                    $session->sendMessage("homes_success_list", ['list' => $list, 'count' => count($homes)]);
                    return;
                }

            default:
                $session->sendMessage("&cUse /{label} help", ['label' => $commandLabel]);
        }
    }
}
