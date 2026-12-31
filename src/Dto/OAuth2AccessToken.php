<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Dto;

/** In-process access token and provider-verified immutable remote account ID. */
final class OAuth2AccessToken {
	public function __construct(public readonly string $subject, #[\SensitiveParameter] private readonly string $value) {}
	public function token(): string { return $this->value; }
	public function __debugInfo(): array { return []; }
	public function __serialize(): array { throw new \LogicException('OAuth2 token is not serializable.'); }
	public function __unserialize(array $data): void { throw new \LogicException('OAuth2 token is not serializable.'); }
}
