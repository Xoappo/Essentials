<?php

namespace xoapp\essentials\task;

use pocketmine\scheduler\Task;
use xoapp\essentials\factory\TpaFactory;

class TpaTask extends Task
{
    public function onRun(): void
    {
        TpaFactory::update();
    }
}
