<?php

namespace xoapp\essentials\listener;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\event\player\PlayerQuitEvent;
use xoapp\essentials\factory\SessionFactory;
use xoapp\essentials\factory\TpaFactory;

class SessionListener implements Listener
{
    public function onJoin(PlayerJoinEvent $event): void
    {
        SessionFactory::create($event->getPlayer());
    }

    public function onQuit(PlayerQuitEvent $event): void
    {
        $name = $event->getPlayer()->getName();

        if (($session = SessionFactory::get($name)) !== null) {
            TpaFactory::closeBySession($session);
            SessionFactory::delete($name);
        }
    }
}
