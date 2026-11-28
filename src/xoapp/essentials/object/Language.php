<?php

namespace xoapp\essentials\object;

use xoapp\essentials\utils\StringUtils;

class Language
{
    /** @param array<string, string> $messages */
    public function __construct(
        private readonly string $name,
        private array $messages = []
    )
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    /** @return array<string, string> */
    public function getMessages(): array
    {
        return $this->messages;
    }

    /** @param array<string, string> $replacements */
    public function getMessage(string $id, array $replacements = []): ?string
    {
        if (($message = $this->messages[$id] ?? null) == null) {
            return null;
        }

        return str_replace(StringUtils::formatReplaceKeys($replacements), array_values($replacements), $message);
    }
}
