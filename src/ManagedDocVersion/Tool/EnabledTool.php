<?php

declare(strict_types=1);

namespace ScalarSdk\ManagedDocVersion\Tool;

enum EnabledTool: string
{
    case EXECUTE_REQUEST = 'execute-request';

    case GET_MINI_OPENAPI_SPEC = 'get-mini-openapi-spec';
}
