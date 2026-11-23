<?php

namespace xoapp\essentials\utils;

use Symfony\Component\Filesystem\Path;
use xoapp\essentials\Loader;

class DirNames
{
    public static function main(): string
    {
        return Loader::getInstance()->getDataFolder();
    }
    public static function languages(): string
    {
        return Path::join(self::main(), 'languages/');
    }
}