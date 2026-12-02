<?php

declare(strict_types=1);

namespace ScalarSdk\ServiceContracts;

use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Rules\Rule;
use ScalarSdk\Rules\RuleCreateRulesetAccessGroupParams;
use ScalarSdk\Rules\RuleCreateRulesetParams;
use ScalarSdk\Rules\RuleDeleteRulesetAccessGroupParams;
use ScalarSdk\Rules\RuleDeleteRulesetParams;
use ScalarSdk\Rules\RuleRetrieveRulesetDocumentParams;
use ScalarSdk\Rules\RuleUpdateRulesetParams;
use ScalarSdk\UID;

/**
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
interface RulesRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|RuleCreateRulesetParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UID>
     *
     * @throws APIException
     */
    public function createRuleset(
        string $namespace,
        array|RuleCreateRulesetParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|RuleCreateRulesetAccessGroupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function createRulesetAccessGroup(
        string $slug,
        array|RuleCreateRulesetAccessGroupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RuleDeleteRulesetParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteRuleset(
        string $slug,
        array|RuleDeleteRulesetParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug Path param
     * @param array<string,mixed>|RuleDeleteRulesetAccessGroupParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function deleteRulesetAccessGroup(
        string $slug,
        array|RuleDeleteRulesetAccessGroupParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<list<Rule>>
     *
     * @throws APIException
     */
    public function listRulesets(
        string $namespace,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|RuleRetrieveRulesetDocumentParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<string>
     *
     * @throws APIException
     */
    public function retrieveRulesetDocument(
        string $slug,
        array|RuleRetrieveRulesetDocumentParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $slug_ Path param
     * @param array<string,mixed>|RuleUpdateRulesetParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function updateRuleset(
        string $slug_,
        array|RuleUpdateRulesetParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
