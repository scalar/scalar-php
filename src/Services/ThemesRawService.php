<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\ServiceContracts\ThemesRawContract;
use ScalarSdk\Themes\Theme;
use ScalarSdk\Themes\ThemeCreateParams;
use ScalarSdk\Themes\ThemeReplaceDocumentParams;
use ScalarSdk\Themes\ThemeUpdateParams;
use ScalarSdk\UID;

/**
 * Themes.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class ThemesRawService implements ThemesRawContract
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
     * Create a team theme.
     *
     * @param array{
     *   document: string, name: string, slug: string, description?: string
     * }|ThemeCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        array|ThemeCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ThemeCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/themes',
            body: (object) $parsed,
            options: $options,
            convert: UID::class,
        );
    }

    /**
     * @api
     *
     * Get the theme document by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieve(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/themes/%1$s', $slug],
            headers: ['Accept' => 'text/plain'],
            options: $requestOptions,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Update theme metadata.
     *
     * @param array{description?: string, name?: string}|ThemeUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function update(
        string $slug,
        array|ThemeUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ThemeUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/themes/%1$s', $slug],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * List all team themes.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<Theme>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse
    {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/themes',
            options: $requestOptions,
            convert: new ListOf(Theme::class),
        );
    }

    /**
     * @api
     *
     * Delete a theme by slug.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $slug,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/themes/%1$s', $slug],
            options: $requestOptions,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Replace the theme document.
     *
     * @param array{document: string}|ThemeReplaceDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function replaceDocument(
        string $slug,
        array|ThemeReplaceDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ThemeReplaceDocumentParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['v1/themes/%1$s', $slug],
            body: (object) $parsed,
            options: $options,
            convert: 'mixed',
        );
    }
}
