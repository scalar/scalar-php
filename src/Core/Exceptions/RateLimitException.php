<?php

namespace ScalarSdk\Core\Exceptions;

class RateLimitException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Rate Limit Exception';
}
