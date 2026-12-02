<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Themes\Theme;
use ScalarSdk\Themes\ThemeCreateParams;
use ScalarSdk\Themes\ThemeReplaceDocumentParams;
use ScalarSdk\Themes\ThemeUpdateParams;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface ThemesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|ThemeCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function create(
        array|ThemeCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ThemeUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<Theme>>
     *
     * @throws APIException
     */
    public function list(RequestOptions|array|null $requestOptions = null): BaseResponse;

    /**
     * @api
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ThemeReplaceDocumentParams $params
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
    ): BaseResponse;
}
