<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\Core\Util;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\ThemesContract;
use ScalarSdk\Themes\Theme;
use ScalarSdk\UID;

/**
 * Themes.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class ThemesService implements ThemesContract
{
    /**
     * @api
     */
    public ThemesRawService $raw;

    /**
     * @internal
     */
    public function __construct(
        private Client $client,
    ) {
        $this->raw = new ThemesRawService($client);
    }

    /**
     * @api
     *
     * Create a team theme.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $document,
        string $name,
        string $slug,
        ?string $description = null,
        RequestOptions|array|null $requestOptions = null,
    ): UID {
        $params = Util::removeNulls([
            'document' => $document,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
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
     * Get the theme document by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): string {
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
     * Update theme metadata.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        ?string $description = null,
        ?string $name = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls([
            'description' => $description,
            'name' => $name,
        ]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }

    /**
     * @api
     *
     * List all team themes.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return list<Theme>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): array
    {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a theme by slug.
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

    /**
     * @api
     *
     * Replace the theme document.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function replaceDocument(
        string $slug,
        string $document,
        RequestOptions|array|null $requestOptions = null,
    ): mixed {
        $params = Util::removeNulls(['document' => $document]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->replaceDocument(
            $slug,
            params: $params,
            requestOptions: $requestOptions,
        );

        return $response->parse();
    }
}
