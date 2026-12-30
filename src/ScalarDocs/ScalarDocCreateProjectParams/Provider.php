<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocCreateProjectParams;

enum Provider: string
{
    case FORGEJO = 'forgejo';

    case GITHUB = 'github';

    case BITBUCKET = 'bitbucket';

    case GITLAB = 'gitlab';
}
