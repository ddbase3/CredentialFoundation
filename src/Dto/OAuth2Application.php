<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Dto;

/** Confidential client configuration, intended remote identity, and trusted local connection binding. */
final class OAuth2Application {
	/** @param string|null $configurationId Optional provider-issued login configuration ID. */
	public function __construct(
		public readonly string $provider, public readonly string $resourceKey,
		public readonly string $revision, public readonly string $handle,
		public readonly string $clientId, #[\SensitiveParameter] private readonly string $secret,
		public readonly string $profile, public readonly ?string $configurationId = null
	) {
		if (!preg_match('/^[a-z][a-z0-9_]{0,63}$/D', $provider) || $resourceKey === '' || $revision === ''
			|| $handle === '' || $clientId === '' || $secret === '' || $profile === ''
			|| preg_match('/[\x00-\x20\x7f]/', $clientId . $secret)
			|| ($configurationId !== null && !preg_match('/^[A-Za-z0-9._-]{1,255}$/D', $configurationId))) {
			throw new \RuntimeException('oauth2_invalid_application');
		}
	}
	public function secret(): string { return $this->secret; }
	public function binding(): string {
		$values = [$this->provider,$this->resourceKey,$this->handle,$this->clientId,$this->secret,$this->profile];
		// Preserve the existing grant binding for applications without a configuration.
		if ($this->configurationId !== null) $values[] = $this->configurationId;
		return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
	}
	public function __debugInfo(): array { return ['provider' => $this->provider]; }
	public function __serialize(): array { throw new \LogicException('OAuth2 application is not serializable.'); }
	public function __unserialize(array $data): void { throw new \LogicException('OAuth2 application is not serializable.'); }
}
