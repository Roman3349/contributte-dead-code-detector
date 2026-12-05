<?php declare(strict_types = 1);

namespace Contributte\DeadCodeDetector\Utils;

use LogicException;
use Nette\Neon\Entity;
use Nette\Neon\Neon;
use function file_get_contents;
use function is_array;
use function is_int;
use function is_string;
use function ltrim;
use function preg_match;
use function sprintf;

/**
 * Helpers for reading Nette DI container configuration.
 */
final class NeonHelper
{

	/**
	 * @param list<string> $paths
	 * @return list<string>
	 */
	public static function readFiles(array $paths): array
	{
		$contents = [];

		foreach ($paths as $path) {
			$content = file_get_contents($path);

			if ($content === false) {
				throw new LogicException(sprintf('Nette container file %s does not exist or is not readable', $path));
			}

			$contents[] = $content;
		}

		return $contents;
	}

	/**
	 * @param list<string> $contents
	 * @return list<array<mixed>>
	 */
	public static function decode(array $contents): array
	{
		$decodedFiles = [];

		foreach ($contents as $content) {
			$decoded = Neon::decode($content);

			if (is_array($decoded)) {
				$decodedFiles[] = $decoded;
			}
		}

		return $decodedFiles;
	}

	/**
	 * Returns config section names of the extension registered in any of the files.
	 *
	 * @param list<array<mixed>> $decodedFiles
	 * @return list<string>
	 */
	public static function findExtensionNames(array $decodedFiles, string $extensionClass): array
	{
		$extensionNames = [];

		foreach ($decodedFiles as $decoded) {
			if (!is_array($decoded['extensions'] ?? null)) {
				continue;
			}

			foreach ($decoded['extensions'] as $extensionName => $extension) {
				// config section name of unnamed extension is generated
				if (!is_int($extensionName) && self::resolveClassName($extension) === $extensionClass) {
					$extensionNames[] = $extensionName;
				}
			}
		}

		return $extensionNames;
	}

	/**
	 * Returns the class name of a NEON value like `Foo\Bar` or `Foo\Bar(@service)`, null for anything else.
	 */
	public static function resolveClassName(mixed $value): ?string
	{
		if ($value instanceof Entity) {
			$value = $value->value;
		}

		if (!is_string($value) || preg_match('~^\\\\?[A-Za-z_][A-Za-z0-9_]*(\\\\[A-Za-z_][A-Za-z0-9_]*)*$~', $value) !== 1) {
			return null;
		}

		return ltrim($value, '\\');
	}

}
