<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Conversion;

/**
 * @internal
 */
final class CoerceState
{
    public function __construct(
        public bool $translateNames = true,
        public int $yes = 0,
        public int $no = 0,
        public int $maybe = 0,
        public int $branched = 0,
        // Set only when a caller sets a value on a model (`SdkModel::offsetSet`), never while a response
        // is decoded. It keeps the caller's string in a union (no up-front date-time arm pick,
        // `UnionOf::coerce`) and in a list or map of date-times (`ArrayOf::coerce`); a plain date-time
        // property still parses it.
        public bool $keepsDateTimeStrings = false,
    ) {}
}
