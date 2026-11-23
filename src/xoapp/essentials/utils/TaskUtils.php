<?php

namespace xoapp\essentials\utils;

use Closure;
use pocketmine\scheduler\ClosureTask;
use pocketmine\scheduler\Task;
use xoapp\essentials\Loader;

class TaskUtils
{
    public static function repeatingTask(Task|Closure $task, int $ticks = 20): void
    {
        Loader::getInstance()->getScheduler()->scheduleRepeatingTask(
            $task instanceof Task ? $task : new ClosureTask($task), $ticks
        );
    }

    public static function delayedTask(Task|Closure $task, int $delay = 20): void
    {
        Loader::getInstance()->getScheduler()->scheduleDelayedTask(
            $task instanceof Task ? $task : new ClosureTask($task), $delay
        );
    }
}
