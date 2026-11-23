<?php

namespace xoapp\essentials\config;

use pocketmine\utils\Config;
use Symfony\Component\Filesystem\Path;
use xoapp\essentials\utils\Logger;

class DataCreator
{
    private Config $config;

    /** @param array<string> $paths */
    public function __construct(array $paths = [], int $type = Config::YAML)
    {
        $file = Path::join(...$paths);

        if (!file_exists($file) && !touch($file)) {
            Logger::error("file can't be created {file}", ['file' => $file]);
        }

        $this->config = new Config($file, $type);
    }

    public function set(string $key, mixed $value): void
    {
        $this->config->set($key, $value);
        $this->config->save();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->config->get($key, $default);
    }

    /** @return array<mixed, mixed> */
    public function getAll(bool $keys = false): array
    {
        return $this->config->getAll($keys);
    }

    public function delete(string $key): void
    {
        $this->config->remove($key);
        $this->config->save();
    }

    /** @param array<mixed, mixed> $data*/
    public function setAll(array $data): void
    {
        $this->config->setAll($data);
        $this->config->save();
    }
}
