<?php

namespace ScalarSdk\Core\Exceptions;

class BadRequestException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Bad Request Exception';
}
