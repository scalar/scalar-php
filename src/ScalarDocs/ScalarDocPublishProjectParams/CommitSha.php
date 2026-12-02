<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocPublishProjectParams;

use ScalarSdk\Core\Concerns\SdkUnion;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-type CommitShaVariants = ''|string
 * @phpstan-type CommitShaShape = CommitShaVariants
 */
final class CommitSha implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['string', 'string'];
    }
}
