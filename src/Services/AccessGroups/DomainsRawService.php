<?php

declare(strict_types=1);

namespace ScalarSdk\Services\AccessGroups;

use ScalarSdk\AccessGroups\Domains\DomainCreateParams;
use ScalarSdk\AccessGroups\Domains\DomainDeleteParams;
use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\AccessGroups\DomainsRawContract;

/**
 * Access Groups.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class DomainsRawService implements DomainsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {}

    /**
     * @api
     *
     * Allow an exact email domain in a group. Requires docs edit permission. A group supports up to 1000 domains.
     *
     * @param array{domain: string}|DomainCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function create(
        string $slug,
        array|DomainCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DomainCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/access-groups/%1$s/domains', $slug],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Remove an exact email domain from a group. Requires docs edit permission. Other allowed domains and emails are preserved.
     *
     * @param array{domain: string}|DomainDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        array|DomainDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = DomainDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/access-groups/%1$s/domains', $slug],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }
}
