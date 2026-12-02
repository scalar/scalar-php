<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion;

use ScalarSdk\Core\Conversion\Concerns\ArrayOf;
use ScalarSdk\Core\Conversion\Contracts\Converter;

/**
 * @internal
 */
final class MapOf implements Converter
{
    use ArrayOf;
}
