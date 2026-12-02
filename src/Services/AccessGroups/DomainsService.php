<?php

declare(strict_types=1);

namespace ScalarSdk\Services\AccessGroups;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\AccessGroups\DomainsContract;

/**
 * Access Groups.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class DomainsService implements DomainsContract
{
    /**
     * @api
     */
    public DomainsRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new DomainsRawService($client);
    }

    /**
     * @api
     *
     * Allow an exact email domain in a group. Requires docs edit permission. A group supports up to 1000 domains.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        string $domain,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['domain' => $domain]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove an exact email domain from a group. Requires docs edit permission. Other allowed domains and emails are preserved.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        string $domain,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['domain' => $domain]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
