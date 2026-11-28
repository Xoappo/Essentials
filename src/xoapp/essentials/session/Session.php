<?php

namespace xoapp\essentials\session;

use pocketmine\data\bedrock\EffectIds;
use pocketmine\entity\effect\EffectInstance;
use pocketmine\entity\effect\VanillaEffects;
use pocketmine\Server;
use pocketmine\player\Player;
use pocketmine\utils\Config;
use pocketmine\utils\TextFormat;
use pocketmine\world\format\io\FastChunkSerializer;
use xoapp\essentials\config\DataCreator;
use xoapp\essentials\factory\LanguageFactory;
use xoapp\essentials\object\CustomHome;
use xoapp\essentials\object\TpaRequest;
use xoapp\essentials\utils\DirNames;
use xoapp\essentials\utils\Logger;
use xoapp\essentials\utils\StringUtils;

class Session
{
    /** @var TpaRequest[] */
    private array $requests = [];

    private DataCreator $creator;

    /** @param CustomHome[] **/
    private array $homes = [];

    private bool $autoFeed = false;
    private bool $autoHealing = false;
    private bool $nightVision = false;

    public function __construct(
        private readonly string $name
    ) {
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

    public function getName(): string
    {
        return $this->name;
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
        $language = LanguageFactory::get($locale) ?? LanguageFactory::get(LanguageFactory::getDefault());

        $message = $language?->getMessage($message, $replacements);

        if ($message == null) {
            if (str_contains($message, "_")) {
                return;
            }

            $replacements = StringUtils::formatReplaceKeys($replacements);
            $message = str_replace(array_keys($replacements), $replacements, $message);

            $player->sendMessage(TextFormat::colorize($message));
        } else {
            $player->sendMessage(TextFormat::colorize($message));
        }
    }

    public function getRequest(string $uuid): ?TpaRequest
    {
        return $this->requests[$uuid] ?? null;
    }

    /** @return TpaRequest[] */
    public function getAll(): array
    {
        return $this->requests;
    }

    public function countRequests(): int
    {
        return count($this->requests);
    }

    /** @return TpaRequest[] */
    public function getReceivedRequests(): array
    {
        return array_filter($this->requests, fn(TpaRequest $request) => $request->getReceiver() === $this);
    }

    public function countReceivedRequests(): int
    {
        return count($this->getReceivedRequests());
    }

    public function setRequest(TpaRequest $request): void
    {
        $this->requests[$request->getUuid()] = $request;
    }

    public function deleteRequest(string $uuid): void
    {
        unset($this->requests[$uuid]);
    }

    public function getHomes(): array
    {
        return $this->homes;
    }

    public function getHome(string $name): ?CustomHome
    {
        return $this->homes[$name] ?? null;
    }

    public function isAutoFeed(): bool
    {
        return $this->autoFeed;
    }

    public function isAutoHealing(): bool
    {
        return $this->autoHealing;
    }

    public function isNightVision(): bool
    {
        return $this->nightVision;
    }

    public function setHome(CustomHome $home): void
    {
        $this->homes[$home->getName()] = $home;
    }

    public function setAutoFeed(bool $option = true): void
    {
        $this->autoFeed = $option;
    }

    public function setAutoHealing(bool $option = true): void
    {
        $this->autoHealing = $option;
    }

    public function setNightVision(bool $option = true): void
    {
        $this->nightVision = $option;

        if (!$option) {
            $this->getPlayer()?->getEffects()->remove(VanillaEffects::NIGHT_VISION());
        }
    }

    public function deleteHome(string $name): void
    {
        if (isset($this->homes[$name])) {
            $this->creator->delete($name);
        }

        unset($this->homes[$name]);
    }

    public function update(): void
    {
        if (($player = $this->getPlayer()) == null) {
            return;
        }

        if ($this->autoFeed) {
            $player->getHungerManager()->setFood($player->getHungerManager()->getMaxFood());
        }

        if ($this->nightVision) {
            $player->getEffects()->add(new EffectInstance(VanillaEffects::NIGHT_VISION(), null, 0, false));
        }

        if ($this->autoHealing) {
            $player->setHealth($player->getMaxHealth());
        }
    }

    public function close(): void
    {
        $this->creator->setAll(array_map(fn(CustomHome $home) => $home->toArray(), $this->homes));
    }
}
