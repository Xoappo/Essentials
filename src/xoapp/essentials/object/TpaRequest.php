<?php

namespace xoapp\essentials\object;

use xoapp\essentials\factory\TpaFactory;
use xoapp\essentials\session\Session;
use xoapp\essentials\utils\Logger;

class TpaRequest
{
    public function __construct(
        private readonly string $uuid,
        private readonly Session $sender,
        private readonly Session $receiver,
        private int $countdown = 60
    )
    {
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function process(): void
    {
        if (($sender = $this->sender->getPlayer()) == null) {
            Logger::error("Can't process tpa_request {uuid} by sender is offline", ['uuid' => $this->uuid]);
            return;
        }

        if (($receiver = $this->receiver->getPlayer()) == null) {
            Logger::error("Can't process tpa_request {uuid} by receiver is offline", ['uuid' => $this->uuid]);
            return;
        }

        $sender->teleport($receiver->getLocation());

        $this->receiver->sendMessage("tpa_success_receiver", ['sender' => $sender->getName()]);
        $this->sender->sendMessage("tpa_success_sender", ['receiver' => $receiver->getName()]);

        $this->delete();
    }

    public function update(): void
    {
        if ($this->sender->getPlayer() == null || $this->receiver->getPlayer() == null) {
            $this->delete();
        }

        $this->countdown--;
    }

    public function delete(): void
    {
        $this->receiver->setUserRequest();
        $this->sender->setUserRequest();

        TpaFactory::delete($this->uuid);
    }
}
