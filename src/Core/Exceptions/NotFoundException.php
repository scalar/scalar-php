<?php

namespace ScalarSdk\Core\Exceptions;

class NotFoundException extends APIStatusException
{
    /** @var string */
    protected const DESC = 'ScalarSdk Not Found Exception';
}
