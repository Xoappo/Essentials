<?php

namespace xoapp\essentials\object;

use pocketmine\entity\Location;
use xoapp\essentials\session\Session;
use xoapp\essentials\utils\StringUtils;

class CustomWarp
{
    public function __construct(
        private readonly string $name,
        private ?string $permission = null,
        private ?string $lastUsage = null,
        private int $usages = 0,
        private ?Location $location = null
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getPermission(): ?string
    {
        return $this->permission;
    }

    public function getLastUsage(): ?string
    {
        return $this->lastUsage;
    }

    public function getUsages(): int
    {
        return $this->usages;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setPermission(?string $permission = null): void
    {
        $this->permission = $permission;
    }

    public function setLocation(?Location $location = null): void
    {
        $this->location = $location;
    }

    public function tryToTeleport(Session $session): void
    {
        if (($player = $session->getPlayer()) == null) {
            return;
        }

        if (!$this->location->isValid()) {
            $session->sendMessage("warp_teleport_error", ['warp' => $this->name]);
            return;
        }

        if ($this->permission !== null && !$player->hasPermission($this->permission)) {
            $session->sendMessage("warp_no_permission", ['warp' => $this->name]);
            return;
        }

        $this->lastUsage = $player->getName();
        $this->usages += 1;

        $player->teleport($this->location);
        $session->sendMessage("warp_teleported", ['warp' => $this->name]);
    }

    /** @return array<string, ?string> */
    public function toArray(): array
    {
        return [
            'permission' => $this->permission,
            'lastUsage' => $this->lastUsage,
            'usages' => $this->usages,
            'location' => StringUtils::posToString($this->location)
        ];
    }
}
