<?php

namespace ScalarSdk\Core\Exceptions;

class PermissionDeniedException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Permission Denied Exception';
}
