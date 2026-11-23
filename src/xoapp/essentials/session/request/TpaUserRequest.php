<?php

namespace xoapp\essentials\request;

use xoapp\essentials\factory\TpaFactory;
use xoapp\essentials\object\TpaRequest;

readonly class TpaUserRequest
{
    public function __construct(private readonly string $uuid)
    {
    }

    public function get(): ?TpaRequest
    {
        return TpaFactory::get($this->uuid);
    }
}
