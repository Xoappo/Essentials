<?php

namespace xoapp\essentials\factory;

use xoapp\essentials\object\TpaRequest;
use xoapp\essentials\session\Session;

class TpaFactory
{
    /** @var TpaRequest[] */
    private static array $requests = [];

    public static function create(TpaRequest $request): void
    {
        self::$requests[$request->getUuid()] = $request;

        $request->getSender()->setRequest($request);
        $request->getReceiver()->setRequest($request);
    }

    public static function get(string $uuid): ?TpaRequest
    {
        return self::$requests[$uuid] ?? null;
    }

    /** @return TpaRequest[] */
    public static function getAll(): array
    {
        return self::$requests;
    }

    public static function delete(string $uuid): void
    {
        if (($request = self::get($uuid)) !== null) {
            $request->delete();
        }
    }

    public static function remove(string $uuid): void
    {
        unset(self::$requests[$uuid]);
    }

    public static function update(): void
    {
        foreach (self::$requests as $request) {
            $request->update();
        }
    }

    public static function closeBySession(Session $session): void
    {
        foreach (self::$requests as $request) {
            if ($request->getSender() === $session || $request->getReceiver() === $session) {
                self::delete($request->getUuid());
            }
        }
    }

    public static function close(): void
    {
        foreach (array_keys(self::$requests) as $uuid) self::delete($uuid);
    }
}
