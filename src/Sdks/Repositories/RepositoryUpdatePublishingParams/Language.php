<?php

declare(strict_types=1);

namespace ScalarSdk\Sdks\Repositories\RepositoryUpdatePublishingParams;

enum Language: string
{
    case TYPESCRIPT = 'typescript';

    case PYTHON = 'python';

    case CLI = 'cli';

    case CSHARP = 'csharp';

    case JAVA = 'java';

    case RUBY = 'ruby';

    case PHP = 'php';

    case GO = 'go';

    case RUST = 'rust';

    case KOTLIN = 'kotlin';

    case SWIFT = 'swift';

    case CPP = 'cpp';

    case DART = 'dart';
}
