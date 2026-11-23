<?php

namespace xoapp\essentials\factory;

use Symfony\Component\Filesystem\Path;
use xoapp\essentials\config\DataCreator;
use xoapp\essentials\object\Language;
use xoapp\essentials\utils\DirNames;
use xoapp\essentials\utils\Logger;

class LanguageFactory
{
    /** @var Language[] */
    private static array $languages = [];

    private static string $default = "en_US";

    private static ?DataCreator $creator = null;

    public static function initialize(): void
    {
        self::$creator = new DataCreator([DirNames::main(), "languages.yml"]);
        self::$default = self::$creator->get("default", "en_US");

        foreach (self::$creator->get("languages") as $key) {
            $langFile = Path::join(DirNames::languages(), $key . ".yml");

            if (!file_exists($langFile)) {
                Logger::error("Language key not found: {key}", ['key' => $key]);
                continue;
            }

            if (!($messages = file_get_contents($langFile))) {
                Logger::error("Language file cant load: {key}", ['key' => $key]);
                continue;
            }

            self::$languages[$key] = new Language($key, json_decode($messages));
            Logger::info("Language file loaded: {key}", ['key' => $key]);
        }
    }

    public static function get(string $key): ?Language
    {
        return self::$languages[$key] ?? null;
    }

    public static function getDefault(): string
    {
        return self::$default;
    }
}
