<?php

namespace ScalarSdk\Core\Exceptions;

class UnprocessableEntityException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Unprocessable Entity Exception';
}
