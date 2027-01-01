<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Api;

use Base3\CoreFoundation\Api\IBase;
use Base3\CredentialFoundation\Dto\OAuth2ProviderDefinition;

/** Common discovery contract for outbound authorization grant protocols. */
interface IOAuth2GrantProvider extends IBase {
	/** @return string Stable unique provider ID; duplicate IDs must fail closed. */
	public function getId(): string;

	/** @return OAuth2ProviderDefinition Code-owned endpoints, scopes and authorization request requirements. */
	public function getDefinition(): OAuth2ProviderDefinition;
}
