<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CredentialFoundation for BASE3 Framework.
 *
 * CredentialFoundation defines reusable credential and encryption contracts.
 * It supplies DTOs and stateless signing support for BASE3 integrations.
 * Credential storage and management belong to implementation plugins.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de
 * https://github.com/ddbase3/CredentialFoundation
 **********************************************************************/

namespace Base3\CredentialFoundation\Api;

use Base3\CredentialFoundation\Dto\EncryptionKeyMaterial;

/**
 * Runtime access to centrally managed encryption settings, independent of KeyHarbor.
 * Consumers persist the method and key ID alongside ciphertext, never the secret.
 */
interface IEncryptionProfileService {

	/**
	 * Lists the stable IDs of centrally configured profiles for schema-driven
	 * configuration editors. Does not resolve keys or reveal source definitions.
	 * The calling administration surface owns its access decision.
	 *
	 * @return list<string> Profile IDs, sorted lexically; empty if none exist
	 * @throws \RuntimeException If the stored profile catalog is invalid or unavailable
	 */
	public function getProfileIds(): array;

	/**
	 * Resolves the selected profile's active encryption method and key for new data.
	 * Only a null profile reference explicitly means no encryption. An empty,
	 * unknown or invalid non-null profile, method, key ID or source MUST throw.
	 * Secret material stays in memory; no profile or assignment is written.
	 *
	 * @param string|null $profileId Stable configured profile ID or null for no encryption
	 * @return EncryptionKeyMaterial|null Resolved key, or null only for a null reference
	 * @throws \RuntimeException When the selected encryption cannot be used safely
	 * @throws \InvalidArgumentException For an invalid profile ID or method
	 */
	public function getWriteKey(?string $profileId): ?EncryptionKeyMaterial;

	/**
	 * Resolves a historical key from its globally unique ID and stored method.
	 * This operation is intentionally independent of current profile references: the same
	 * consumer may previously have used another profile. Never return an unrelated
	 * key on a method mismatch, missing ID or duplicate definition.
	 *
	 * @param string $method Persisted versioned ICrypt method identifier
	 * @param string $keyId Persisted globally unique key ID
	 * @return string Original secret for decryption only, never for persistence/logging
	 * @throws \RuntimeException When the key is unavailable, ambiguous or has another method
	 */
	public function getReadKey(string $method, string $keyId): string;
}
