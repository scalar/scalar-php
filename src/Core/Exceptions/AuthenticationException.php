<?php

namespace ScalarSdk\Core\Exceptions;

class AuthenticationException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Authentication Exception';
}
