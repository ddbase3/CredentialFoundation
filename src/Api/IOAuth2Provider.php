<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Api;

use Base3\CoreFoundation\Api\IBase;
use Base3\CredentialFoundation\Dto\OAuth2ProviderDefinition;

/** A discoverable provider of outbound OAuth2 authorization and account verification. */
interface IOAuth2Provider extends IBase {
	/** @return string Stable unique provider ID; duplicate IDs must fail closed. */
	public function getId(): string;
	/** @return OAuth2ProviderDefinition Trusted endpoints and required scopes, not request data. */
	public function getDefinition(): OAuth2ProviderDefinition;
	/**
	 * Verify the token represents the intended account, not merely a valid grant.
	 * @param string $handle Configured intended remote account.
	 * @param string $token Private user access token.
	 * @return string Stable remote subject ID.
	 * @throws \RuntimeException If the identity cannot be verified.
	 */
	public function verifyIdentity(string $handle, #[\SensitiveParameter] string $token): string;
}
