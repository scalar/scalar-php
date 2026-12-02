<?php

namespace ScalarSdk\Core\Exceptions;

class InternalServerException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Internal Server Exception';
}
