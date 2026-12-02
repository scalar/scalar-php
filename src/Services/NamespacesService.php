<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\NamespacesContract;

/**
 * Namespaces.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class NamespacesService implements NamespacesContract
{
    /**
     * @api
     */
    public NamespacesRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new NamespacesRawService($client);
    }

    /**
     * @api
     *
     * Get all namespaces for the current team
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<string>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array
    {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }
}
