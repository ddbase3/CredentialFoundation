<?php declare(strict_types=1);

namespace Base3\CredentialFoundation\Api;

/** Host account authorization boundary; never transports client secrets, verifiers or tokens. */
interface IOAuth2AccountConnectionService {
	/** @param int $accountId Native account ID. @return array Public connection status; unsupported accounts return supported=false. @throws \RuntimeException On denial. */
	public function status(int $accountId): array;
	/** @param int $accountId Authorized native account ID. @return array Browser authorization URL and opaque state. @throws \RuntimeException On denial or invalid setup. */
	public function begin(int $accountId): array;
	/** @param int $accountId Native account ID. @param string $state Returned state. @param string|null $code Single-use code or null on denial. @return array Public status. @throws \RuntimeException On mismatch or denial. */
	public function complete(int $accountId, string $state, #[\SensitiveParameter] ?string $code): array;
	/** @param int $accountId Native account ID. @return array Public status after local disconnection. @throws \RuntimeException On denial. */
	public function disconnect(int $accountId): array;
}
