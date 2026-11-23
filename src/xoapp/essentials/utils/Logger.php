<?php

namespace xoapp\essentials\utils;

use xoapp\essentials\Loader;

class Logger
{
    /** @param array<string, string> $replacements  */
    public static function info(string $message, array $replacements = []): void
    {
        Loader::getInstance()->getLogger()->info(str_replace(
            StringUtils::formatReplaceKeys($replacements), array_values($replacements), $message
        ));
    }

    /** @param array<string, string> $replacements  */
    public static function error(string $message, array $replacements = []): void
    {
        Loader::getInstance()->getLogger()->error(str_replace(
            StringUtils::formatReplaceKeys($replacements), array_values($replacements), $message
        ));
    }
}
