<?php

namespace xoapp\essentials\commands\common;

use Override;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\Server;
use xoapp\essentials\commands\EssentialsCommand;
use xoapp\essentials\factory\SessionFactory;
use xoapp\essentials\factory\TpaFactory;
use xoapp\essentials\Loader;
use xoapp\essentials\object\TpaRequest;
use xoapp\essentials\session\Session;

class TpaCommand extends EssentialsCommand
{
    private const MAX_SENT_REQUESTS = 3;
    private const DEFAULT_MAX_RECEIVED_REQUESTS = 3;

    public function __construct()
    {
        parent::__construct("tpa", "essentials.command.tpa", ['tpask']);
    }

    #[Override]
    public function execute(CommandSender $sender, string $commandLabel, array $args): void
    {
        if (!$sender instanceof Player) {
            return;
        }

        if (!$this->testPermissionSilent($sender)) {
            return;
        }

        if (($session = SessionFactory::get($sender->getName())) == null) {
            return;
        }

        if (!isset($args[0])) {
            $session->sendMessage("tpa_usage", ['label' => $commandLabel]);
            return;
        }

        switch (strtolower($args[0])) {
            case "accept":
            case "deny": {
                $this->handleResponse($session, strtolower($args[0]), $args[1] ?? null);
                return;
            }
        }

        $this->sendRequest($session, $args[0]);
    }

    private function sendRequest(Session $session, string $name): void
    {
        if (strtolower($name) === strtolower($session->getName())) {
            $session->sendMessage("tpa_error_self");
            return;
        }

        $target = Server::getInstance()->getPlayerExact($name) ?? Server::getInstance()->getPlayerByPrefix($name);

        if ($target == null || ($targetSession = SessionFactory::get($target->getName())) == null) {
            $session->sendMessage("tpa_error_no_player", ['receiver' => $name]);
            return;
        }

        if ($session->countRequests() >= self::MAX_SENT_REQUESTS) {
            $session->sendMessage("tpa_error_limit", ['limit' => self::MAX_SENT_REQUESTS]);
            return;
        }

        $maxReceived = $this->getMaxReceivedRequests();

        if ($targetSession->countReceivedRequests() >= $maxReceived) {
            $session->sendMessage("tpa_error_limit", ['limit' => $maxReceived]);
            return;
        }

        foreach ($session->getAll() as $request) {
            if ($request->getReceiver() === $targetSession) {
                $session->sendMessage("tpa_error_send", ['receiver' => $target->getName()]);
                return;
            }
        }

        $timeout = Loader::getInstance()->getConfigData("tpa_timeout", 60);
        $timeout = is_int($timeout) ? max(1, $timeout) : 60;

        $request = new TpaRequest(bin2hex(random_bytes(16)), $session, $targetSession, $timeout);
        TpaFactory::create($request);

        $session->sendMessage("tpa_success_send", ['receiver' => $target->getName()]);
        $targetSession->sendMessage("tpa_request_coming", ['sender' => $session->getName()]);
        $targetSession->sendMessage("tpa_time_left", ['sender' => $session->getName(), 'time' => $timeout]);
    }

    private function getMaxReceivedRequests(): int
    {
        $limit = Loader::getInstance()->getConfigData("tpa_max_received", self::DEFAULT_MAX_RECEIVED_REQUESTS);

        return is_int($limit) ? max(1, $limit) : self::DEFAULT_MAX_RECEIVED_REQUESTS;
    }

    private function handleResponse(Session $session, string $action, ?string $name): void
    {
        $request = null;

        foreach ($session->getAll() as $candidate) {
            if ($candidate->getReceiver() !== $session) {
                continue;
            }

            if ($name !== null && strtolower($candidate->getSender()->getName()) !== strtolower($name)) {
                continue;
            }

            $request = $candidate;
            break;
        }

        if ($request == null) {
            $session->sendMessage("tpa_no_request");
            return;
        }

        if ($action === "accept") {
            $request->process();
            return;
        }

        $request->deny();
    }
}
