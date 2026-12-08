<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin;

use Generated\Shared\Transfer\IdentityProviderAuthorizationRequestTransfer;
use Generated\Shared\Transfer\IdentityProviderAuthorizationResponseTransfer;

/**
 * Use this plugin to create the authorization request of an identity provider for a Backend API sign-in.
 * OauthBackendApi checks the identity provider and the redirect URI before it calls the plugin.
 * An identity provider adapter implements this interface together with {@link \Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\UserIdentityProviderPluginInterface} and {@link \Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\IdentityProviderClientStrategyPluginInterface}.
 */
interface IdentityProviderAuthorizationStrategyPluginInterface
{
    /**
     * Specification:
     * - Checks whether the plugin serves `IdentityProviderAuthorizationRequestTransfer.identityProvider` for the Backend API.
     *
     * @api
     */
    public function isApplicable(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): bool;

    /**
     * Specification:
     * - Requires `IdentityProviderAuthorizationRequestTransfer.identityProvider`, `.redirectUri` and `.codeChallenge`.
     * - Builds the authorization URL with `response_type=code`, `client_id`, `redirect_uri`, `scope`, `state`, `code_challenge` and `code_challenge_method=S256`.
     * - Returns `isSuccessful=true` with `authorizationUrl` and `state`. Stores nothing.
     * - Returns `isSuccessful=false` when it cannot build the authorization URL.
     * - Does not check `redirectUri`.
     *
     * @api
     */
    public function createAuthorizationRequest(
        IdentityProviderAuthorizationRequestTransfer $identityProviderAuthorizationRequestTransfer
    ): IdentityProviderAuthorizationResponseTransfer;
}
