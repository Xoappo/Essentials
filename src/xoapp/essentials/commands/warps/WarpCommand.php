<?php

namespace xoapp\essentials\commands\warps;

use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;
use xoapp\essentials\factory\WarpFactory;
use xoapp\essentials\object\CustomWarp;
use xoapp\essentials\session\Session;
use xoapp\essentials\utils\StringUtils;

class WarpCommand extends EssentialsCommand
{
    public function __construct()
    {
        parent::__construct("warp", "essentials.command.warp", ['warps']);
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
            $session->sendMessage("&cUse /{label} <name>", ['label' => $commandLabel]);
            return;
        }

        if (!$sender->hasPermission("essentials.warps.admin")) {
            $this->tryToTeleport($args[0], $session);
            return;
        }

        switch (strtolower($args[0])) {
            case "help": {
                    $lines = [
                        "&l&b|&r Use /{label} make <name> <?permission> - To create new warp (only set name for no permission)",
                        "&l&b|&r Use /{label} <delete:rm> <name> - To Delete warp",
                        "&l&b|&r Use /{label} list - To see all warps",
                        "&l&b|&r Use /{label} info <name> - See warp information"
                    ];

                    $session->sendMessage(implode("\n", $lines), ['label' => $commandLabel]);
                    return;
                }

            case "make": {
                    if (!isset($args[0])) {
                        $session->sendMessage("&cUse /{label} make <name> <?permission>", ['label' => $commandLabel]);
                        return;
                    }

                    if (($warp = WarpFactory::get($args[1])) !== null) {
                        $session->sendMessage("warp_already_exists", ['warp' => $args[1]]);
                        return;
                    }

                    $permission = $args[2] ?? null;
                    WarpFactory::make(new CustomWarp($arg[1], $permission, null, 0, $sender->getLocation()));

                    $session->sendMessage("warp_success_created", ['warp' => $args[1], 'permission' => $args[2] ?? "N/P"]);
                    return;
                }

            case "rm":
            case "delete": {
                    if (!isset($arg[0])) {
                        $session->sendMessage("&cUse /{label} <delete:rm> <name>");
                        return;
                    }

                    if (($warp = WarpFactory::get($args[1])) == null) {
                        $session->sendMessage("warp_no_exists", ['warp' => $args[1]]);
                        return;
                    }

                    WarpFactory::delete($args[1]);
                    $session->sendMessage("warp_success_deleted", ['warp' => $args[1]]);
                    return;
                }

            case "list": {
                    $warpKeys = array_keys(WarpFactory::getAll());
                    $list = implode(", ", $warpKeys);

                    $session->sendMessage("warp_list", ['list' => $list, 'count' => count($warpKeys)]);
                    return;
                }

            case "info": {
                    if (!isset($args[1])) {
                        $session->sendMessage("&cUse /{label} info <name>", ['label' => $commandLabel]);
                        return;
                    }

                    if (($warp = WarpFactory::get($args[1])) == null) {
                        $session->sendMessage("warp_no_exists", ['warp' => $args[1]]);
                        return;
                    }

                    $session->sendMessage("warp_info", [
                        'warp_name' => $warp->getName(),
                        'location' => StringUtils::posToString($warp->getLocation()),
                        'permission' => $warp->getPermission() ?? "N/P",
                        'lastUsage' => $warp->getLastUsage() ?? "N/A",
                        'usages' => $warp->getUsages()
                    ]);
                    return;
                }

            default:
                $this->tryToTeleport($args[0], $session);
        }
    }

    private function tryToTeleport(string $name, Session $session): void
    {
        if (($warp = WarpFactory::get($name)) !== null) {
            $warp->tryToTeleport($session);
        } else {
            $session->sendMessage("warp_no_exists", ['warp' => $name]);
        }
    }
}
