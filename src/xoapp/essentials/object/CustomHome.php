<?php

namespace xoapp\essentials\object;

use pocketmine\entity\Location;
use xoapp\essentials\session\Session;
use xoapp\essentials\utils\StringUtils;

readonly class CustomHome
{
    public function __construct(
        private string $name,
        private Location $location,
        private Session $session
    )
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLocation(): Location
    {
        return $this->location;
    }

    public function tryToTeleport(): void
    {
        if (($player = $this->session->getPlayer()) == null) {
            return;
        }

        if (!$this->location->isValid()) {
            $this->session->sendMessage("home_error_teleport", ['home' => $this->name]);
            return;
        }

        $player->teleport($this->location);
        $this->session->sendMessage("home_success_teleport", ['home' => $this->name]);
    }

    /** @return array<string, string> */
    public function toArray(): array
    {
        return ['location' => StringUtils::posToString($this->location)];
    }
}
