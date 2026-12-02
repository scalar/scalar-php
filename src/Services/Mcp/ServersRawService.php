<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Mcp;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Mcp\Servers\ServerCreateParams;
use ScalarSdk\Mcp\Servers\ServerListResponseItem;
use ScalarSdk\Mcp\Servers\ServerNewResponse;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Mcp\ServersRawContract;

/**
 * MCP.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class ServersRawService implements ServersRawContract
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
     * Create an MCP server linking the API documents of the named versions and the named docs projects. The server builds from each linked document’s versions, not only the version named.
     *
     * @param array{
     *   name: string,
     *   projectUIDs?: list<string>,
     *   slug?: string,
     *   versionUIDs?: list<string>,
     * }|ServerCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ServerNewResponse>
     *
     * @throws APIException
     */
    public function create(
        array|ServerCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ServerCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/mcp/servers',
            body: (object) $parsed,
            options: $options,
            convert: ServerNewResponse::class,
        );
    }

    /**
     * @api
     *
     * List every MCP server on the team, each with its environments and the version tag a request that names no version gets there.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<ServerListResponseItem>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/mcp/servers',
            options: $requestOptions,
            convert: new ListOf(ServerListResponseItem::class),
        );
    }
}
