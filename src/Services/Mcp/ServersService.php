<?php

declare(strict_types=1);

namespace ScalarSdk\Services\Mcp;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\Mcp\Servers\ServerListResponseItem;
use ScalarSdk\Mcp\Servers\ServerNewResponse;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\Mcp\ServersContract;

/**
 * MCP.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class ServersService implements ServersContract
{
    /**
     * @api
     */
    public ServersRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new ServersRawService($client);
    }

    /**
     * @api
     *
     * Create an MCP server linking the API documents of the named versions and the named docs projects. The server builds from each linked document’s versions, not only the version named.
     *
     * @param list<string> $projectUIDs
     * @param list<string> $versionUIDs
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        ?array $projectUIDs = null,
        ?string $slug = null,
        ?array $versionUIDs = null,
        RequestOptions|array|null $requestOptions = null,
    ): ServerNewResponse {
        $params = Util::removeNulls([
            'name' => $name,
            'projectUIDs' => $projectUIDs,
            'slug' => $slug,
            'versionUIDs' => $versionUIDs,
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
     * List every MCP server on the team, each with its environments and the version tag a request that names no version gets there.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<ServerListResponseItem>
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
