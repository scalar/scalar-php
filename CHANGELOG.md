# Changelog

## [0.2.0](https://github.com/scalar/scalar-php/compare/v0.1.0...v0.2.0) (2026-12-30)


### ⚠ BREAKING CHANGES

* **api:** 3 breaking changes to the SDK surface.
    - request-shape `delete /v1/sdks/{}/repositories/{} path.#1|Language` — shape kinds differ (enum vs opaque) (breaking: changed in a way existing callers can observe)
    - request-shape `post /v1/sdks/{}/repositories/{}/publishing path.#1|Language` — shape kinds differ (enum vs opaque) (breaking: changed in a way existing callers can observe)
    - request-shape `post /v1/sdks/{}/repositories body.baseBranch` — requiredness differs (review: direction-dependent; read the hunk)
* **api:** 36 breaking changes to the SDK surface.
    - return-typing `delete /v1/access-groups/{}` — one side returns no payload (review: direction-dependent; read the hunk)
    - return-typing `delete /v1/access-groups/{}/domains` — one side returns no payload (review: direction-dependent; read the hunk)
    - return-typing `delete /v1/apis/{}/{}` — one side returns no payload (review: direction-dependent; read the hunk)
    - …and 33 more breaking changes (see the commit body)

### Features

* **api:** add response-shape `get /v1/guides→[].signInExpirySeconds` ([b673e20](https://github.com/scalar/scalar-php/commit/b673e2099dd18827e309b115ad1e917b9e915842))
* **api:** initial SDK generation ([6e14f9b](https://github.com/scalar/scalar-php/commit/6e14f9b2b54119c6e2406ac1929b0335a91b038c))
* **api:** update SDK surface (12 changes) ([b77849a](https://github.com/scalar/scalar-php/commit/b77849ab5e03f5f2a9edb30a4a9f38b7b83e70b8))
* **api:** update SDK surface (3 changes) ([9eed4ae](https://github.com/scalar/scalar-php/commit/9eed4ae44d76db2622583d6ec2ea94a066a261e0))
* **api:** update SDK surface (38 changes) ([fd8fa2e](https://github.com/scalar/scalar-php/commit/fd8fa2ed24901aea6a014285e59ad974f9f685a7))
* **api:** update SDK surface (9 changes) ([2107829](https://github.com/scalar/scalar-php/commit/2107829d29b9696f38437ced79df7c53e0327b29))


### Chores

* **api:** update generated SDK content ([98f65d7](https://github.com/scalar/scalar-php/commit/98f65d78e3351edfa97822762c8a959bff7a745b))
* **api:** update generated SDK content ([527b851](https://github.com/scalar/scalar-php/commit/527b851aec0a5790d80e762ab2a40c06a2854110))
* **api:** update generated SDK content ([4283776](https://github.com/scalar/scalar-php/commit/4283776ded3c5d29ab06b5722d6025f4247d9530))
