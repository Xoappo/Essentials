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

    public function getSender(): Session
    {
        return $this->sender;
    }

    public function getReceiver(): Session
    {
        return $this->receiver;
    }

    public function getCountdown(): int
    {
        return $this->countdown;
    }

    public function getRemainingTime(): int
    {
        return $this->countdown;
    }

    public function process(): void
    {
        if (($sender = $this->sender->getPlayer()) == null) {
            Logger::error("Can't process tpa_request {uuid} by sender is offline", ['uuid' => $this->uuid]);
            $this->delete();
            return;
        }

        if (($receiver = $this->receiver->getPlayer()) == null) {
            Logger::error("Can't process tpa_request {uuid} by receiver is offline", ['uuid' => $this->uuid]);
            $this->delete();
            return;
        }

        $sender->teleport($receiver->getLocation());

        $this->receiver->sendMessage("tpa_success_receiver", ['sender' => $sender->getName()]);
        $this->sender->sendMessage("tpa_success_sender", ['receiver' => $receiver->getName()]);

        $this->delete();
    }

    public function deny(): void
    {
        $this->receiver->sendMessage("tpa_success_deny", ['sender' => $this->sender->getName()]);
        $this->sender->sendMessage("tpa_denied_sender", ['receiver' => $this->receiver->getName()]);

        $this->delete();
    }

    public function update(): void
    {
        if ($this->sender->getPlayer() == null || $this->receiver->getPlayer() == null) {
            $this->delete();
            return;
        }

        $this->countdown--;

        if ($this->countdown <= 0) {
            $this->sender->sendMessage("tpa_expired", ['player' => $this->receiver->getName()]);
            $this->receiver->sendMessage("tpa_expired", ['player' => $this->sender->getName()]);
            $this->delete();
        }
    }

    public function delete(): void
    {
        $this->sender->deleteRequest($this->uuid);
        $this->receiver->deleteRequest($this->uuid);

        TpaFactory::remove($this->uuid);
    }
}
