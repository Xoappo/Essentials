<?php

namespace xoapp\essentials\session;

use pocketmine\Server;
use pocketmine\player\Player;
use pocketmine\utils\Config;
use pocketmine\utils\TextFormat;
use xoapp\essentials\config\DataCreator;
use xoapp\essentials\factory\LanguageFactory;
use xoapp\essentials\object\CustomHome;
use xoapp\essentials\request\TpaUserRequest;
use xoapp\essentials\utils\DirNames;
use xoapp\essentials\utils\Logger;
use xoapp\essentials\utils\StringUtils;

class Session
{
    private ?TpaUserRequest $userRequest = null;

    private DataCreator $creator;

    /** @param CustomHome[] */
    private array $homes = [];

    public function __construct(
        private readonly string $name
    )
    {
        $this->creator = new DataCreator([DirNames::main(), "homes/", $this->name . ".json"], Config::JSON);

        foreach ($this->creator->getAll(true) as $key => $data) {
            $location = StringUtils::posFromString($data['location']);

            if ($location == null) {
                Logger::error("Can't load home {home} from player {player} by invalid location", ['home' => $key, 'player' => $this->name]);
                continue;
            }

            $this->setHome(new CustomHome($key, $location, $this));
        }

        Logger::info("Successfully loaded {homes} homes from player {player}", ['homes' => count($this->homes), 'player' => $this->name]);
    }

    public function getPlayer(): ?Player
    {
        return Server::getInstance()->getPlayerExact($this->name);
    }

    /** @param array<string, string> $replacements */
    public function sendMessage(string $message, array $replacements = []): void
    {
        if (($player = $this->getPlayer()) == null) {
            return;
        }

        $locale = $player->getLocale();
        $language = LanguageFactory::get($locale) ?? LanguageFactory::getDefault();

        $message = $language->getMessage($message, $replacements);
        if ($message == null) {
            return;
        }

        $player->sendMessage(TextFormat::colorize($message));
    }

    public function getUserRequest(): ?TpaUserRequest
    {
        return $this->userRequest;
    }

    public function getHomes(): array
    {
        return $this->homes;
    }

    public function getHome(string $name): ?CustomHome
    {
        return $this->homes[$name] ?? null;
    }

    public function setUserRequest(?TpaUserRequest $userRequest = null): void
    {
        $this->userRequest = $userRequest;
    }

    public function setHome(CustomHome $home): void
    {
        $this->homes[$home->getName()] = $home;
    }

    public function deleteHome(string $name): void
    {
        if (isset($this->homes[$name])) {
            $this->creator->delete($name);
        }

        unset($this->homes[$name]);
    }

    public function close(): void
    {
        $this->creator->setAll(array_map(fn (CustomHome $home) => $home->toArray(), $this->homes));
    }
}
