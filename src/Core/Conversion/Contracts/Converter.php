<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion\Contracts;

use ScalarSdk\Core\Conversion\CoerceState;
use ScalarSdk\Core\Conversion\DumpState;

/**
 * @internal
 */
interface Converter
{
    /**
     * @internal
     */
    public function coerce(mixed $value, CoerceState $state): mixed;

    /**
     * @internal
     */
    public function dump(mixed $value, DumpState $state): mixed;
}
