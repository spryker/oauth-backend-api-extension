<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ResourceOwnerRequestTransfer;
use Generated\Shared\Transfer\ResourceOwnerResponseTransfer;

/**
 * Use this plugin to exchange an authorization code of an identity provider for its resource owner in a Backend API sign-in.
 * OauthBackendApi checks the identity provider and the redirect URI before it calls the plugin.
 * An identity provider adapter implements this interface together with {@link \Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\UserIdentityProviderPluginInterface} and {@link \Spryker\Zed\OauthBackendApiExtension\Dependency\Plugin\IdentityProviderAuthorizationStrategyPluginInterface}.
 */
interface IdentityProviderClientStrategyPluginInterface
{
    /**
     * Specification:
     * - Checks whether the plugin serves `ResourceOwnerRequestTransfer.provider` for the Backend API.
     *
     * @api
     */
    public function isApplicable(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): bool;

    /**
     * Specification:
     * - Requires `ResourceOwnerRequestTransfer.provider`, `.code`, `.codeVerifier` and `.redirectUri`.
     * - Exchanges the authorization code with the code verifier and the redirect URI at the identity provider.
     * - Maps the resource owner to `ResourceOwnerResponseTransfer.resourceOwner` with `provider` (the client name), `id`, `email`, `firstName` and `lastName`.
     * - Returns `isSuccessful=false` for every failure. Does not throw for identity provider or transport errors.
     * - Does not resolve, create or link a user.
     *
     * @api
     */
    public function getResourceOwner(ResourceOwnerRequestTransfer $resourceOwnerRequestTransfer): ResourceOwnerResponseTransfer;
}
