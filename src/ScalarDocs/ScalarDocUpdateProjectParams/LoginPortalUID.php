<?php

declare(strict_types=1);

namespace ScalarSdk\ScalarDocs\ScalarDocUpdateProjectParams;

use ScalarSdk\Core\Concerns\SdkUnion;
use ScalarSdk\Core\Conversion\Contracts\Converter;
use ScalarSdk\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-type LoginPortalUIDVariants = string|''
 * @phpstan-type LoginPortalUIDShape = LoginPortalUIDVariants
 */
final class LoginPortalUID implements ConverterSource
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
