<?php

namespace ScalarSdk\Core\Exceptions;

class ConflictException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Conflict Exception';
}
