<?php

declare(strict_types=1);

namespace ScalarSdk\Core\Concerns;

use ScalarSdk\Core\Conversion;
use ScalarSdk\Core\Conversion\DumpState;
use ScalarSdk\RequestOptions;

/**
 * @internal
 */
trait SdkParams
{
    /**
     * @param array<string, mixed>|RequestOptions|null $options
     *
     * @return array{array<string, mixed>, RequestOptions}
     */
    public static function parseRequest(
        mixed $params,
        array|RequestOptions|null $options,
    ): array {
        $converter = self::converter();
        $state = new DumpState();
        $dumped = (array) Conversion::dump(
            $converter,
            value: $params,
            state: $state,
        );
        // @phpstan-ignore-next-line argument.type
        $opts = RequestOptions::parse($options);

        // A body that cannot be replayed is sent once. Through `withMaxRetries` so the zero is
        // recorded as chosen and is not dropped as an untouched default when the client layers its
        // own options underneath.
        if (!$state->canRetry) {
            $opts = $opts->withMaxRetries(0);
        }

        // @phpstan-ignore-next-line return.type
        return [$dumped, $opts];
    }
}
