<?php

namespace xoapp\essentials\factory;

use xoapp\essentials\object\TpaRequest;

class TpaFactory
{
    /** @var TpaRequest[] */
    private static array $requests = [];

    public static function create(TpaRequest $request): void
    {
        self::$requests[$request->getUuid()] = $request;
    }

    public static function get(string $uuid): ?TpaRequest
    {
        return self::$requests[$uuid] ?? null;
    }

    public static function delete(string $uuid): void
    {
        if (($request = self::get($uuid)) !== null) {
            $request->delete();
        }

        unset(self::$requests[$uuid]);
    }

    public static function close(): void
    {
        foreach (array_keys(self::$requests) as $uuid) self::delete($uuid);
    }
}
