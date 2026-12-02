<?php

declare(strict_types=1);

namespace ScalarSdk\Services;

use ScalarSdk\Client;
use ScalarSdk\Core\Contracts\BaseResponse;
use ScalarSdk\Core\Conversion\ListOf;
use ScalarSdk\Core\Exceptions\APIException;
use ScalarSdk\RequestOptions;
use ScalarSdk\Rules\Rule;
use ScalarSdk\Rules\RuleCreateRulesetAccessGroupParams;
use ScalarSdk\Rules\RuleCreateRulesetParams;
use ScalarSdk\Rules\RuleDeleteRulesetAccessGroupParams;
use ScalarSdk\Rules\RuleDeleteRulesetParams;
use ScalarSdk\Rules\RuleRetrieveRulesetDocumentParams;
use ScalarSdk\Rules\RuleUpdateRulesetParams;
use ScalarSdk\ServiceContracts\RulesRawContract;
use ScalarSdk\UID;

/**
 * Rules.
 *
 * @phpstan-import-type RequestOpts from \ScalarSdk\RequestOptions
 */
final class RulesRawService implements RulesRawContract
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
     * Create a rule in a namespace.
     *
     * @param array{
     *   document: string,
     *   slug: string,
     *   title: string,
     *   description?: string,
     *   isPrivate?: bool,
     * }|RuleCreateRulesetParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RuleCreateRulesetParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/rulesets/%1$s', $namespace],
            body: (object) $parsed,
            options: $options,
            convert: UID::class,
        );
    }

    /**
     * @api
     *
     * Grant an access group to a rule.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, accessGroupSlug: string
     * }|RuleCreateRulesetAccessGroupParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RuleCreateRulesetAccessGroupParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/rulesets/%1$s/%2$s/access-group', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Delete a rule by slug.
     *
     * @param array{namespace: string}|RuleDeleteRulesetParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RuleDeleteRulesetParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/rulesets/%1$s/%2$s', $namespace, $slug],
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * Remove an access group from a rule.
     *
     * @param string $slug Path param
     * @param array{
     *   namespace: string, accessGroupSlug: string
     * }|RuleDeleteRulesetAccessGroupParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RuleDeleteRulesetAccessGroupParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/rulesets/%1$s/%2$s/access-group', $namespace, $slug],
            body: (object) array_diff_key($parsed, array_flip(['namespace'])),
            options: $options,
            convert: 'mixed',
        );
    }

    /**
     * @api
     *
     * List all rulesets in a namespace.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/rulesets/%1$s', $namespace],
            options: $requestOptions,
            convert: new ListOf(Rule::class),
        );
    }

    /**
     * @api
     *
     * Get a rule document by slug.
     *
     * @param array{namespace: string}|RuleRetrieveRulesetDocumentParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RuleRetrieveRulesetDocumentParams::parseRequest(
            $params,
            $requestOptions,
        );
        $namespace = $parsed['namespace'];
        unset($parsed['namespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/rulesets/%1$s/%2$s', $namespace, $slug],
            headers: ['Accept' => 'text/plain'],
            options: $options,
            convert: 'string',
        );
    }

    /**
     * @api
     *
     * Update rule metadata by slug.
     *
     * @param string $slug_ Path param
     * @param array{
     *   pathnamespace: string,
     *   description?: string,
     *   isPrivate?: bool,
     *   bodynamespace?: string,
     *   slug?: string,
     *   title?: string,
     * }|RuleUpdateRulesetParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RuleUpdateRulesetParams::parseRequest(
            $params,
            $requestOptions,
        );
        $pathnamespace = $parsed['pathnamespace'];
        unset($parsed['pathnamespace']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v1/rulesets/%1$s/%2$s', $pathnamespace, $slug_],
            body: (object) array_diff_key(
                $parsed,
                array_flip(['pathnamespace']),
            ),
            options: $options,
            convert: 'mixed',
        );
    }
}
