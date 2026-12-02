<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\AccessGroups\AccessGroupGetResponse;
use ScalarSdk\AccessGroups\AccessGroupNewResponse;
use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\AccessGroupsContract;
use ScalarSdk\Services\AccessGroups\DomainsService;

/**
 * Access Groups.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class AccessGroupsService implements AccessGroupsContract
{
    /**
     * @api
     */
    public AccessGroupsRawService $raw;

    /**
     * @api
     */
    public DomainsService $domains;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new AccessGroupsRawService($client);
        $this->domains = new DomainsService($client);
    }

    /**
     * @api
     *
     * Create a group for the current team. Requires docs edit permission and the access groups billing feature. Domains are exact email domains, without wildcards or implicit subdomain matching.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        mixed $allowedDomains = null,
        ?string $name = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): AccessGroupNewResponse {
        $params = Util::removeNulls([
            'allowedDomains' => $allowedDomains,
            'name' => $name,
            'slug' => $slug,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Get a group and its email and domain allowlists by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): AccessGroupGetResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve(
            $slug,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Update group metadata. Requires docs edit permission. After changing the slug, use the new slug in subsequent requests.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug_,
        ?string $name = null,
        ?string $slug = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['name' => $name, 'slug' => $slug]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(
            $slug_,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a group and remove its project assignments. Requires docs edit permission.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($slug, requestOptions: $requestOptions);

        return $response->parse();
    }
}
