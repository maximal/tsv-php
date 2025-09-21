<?php

namespace Maximal\Tsv;

use function array_keys;
use function count;
use function explode;
use function implode;
use function preg_split;
use function str_replace;
use function strlen;

/**
 * Class for working with the tab-separated values format (TSV).
 */
class Tsv
{
	public const LINE_SEPARATOR = "\n";

	/**
	 * Get TSV text from the given two-dimensional array (table).
	 *
	 * Every cell value will be cast to string using `(string)$value`.
	 * Make sure all values are castable, e.g. all the classes have `__toString()` methods.
	 *
	 * @param array<array> $table Two-dimensional data table
	 * @param string $lineSeparator Line separator; the default one is `\n`
	 * @return string Returns TSV text for the given two-dimensional array (table)
	 */
	public static function getTsv(
		array $table,
		string $lineSeparator = self::LINE_SEPARATOR,
	): string {
		if (count($table) === 0) {
			return '';
		}
		$first = true;
		$keys = [];
		$tsv = [];
		foreach ($table as $row) {
			if ($first) {
				$first = false;
				$keys = array_keys($row);
			}
			$tsvRow = [];
			foreach ($keys as $key) {
				$tsvRow[] = isset($row[$key]) ? self::escapeValue($row[$key]) : '';
			}
			$tsv[] = implode("\t", $tsvRow);
		}
		return implode($lineSeparator, $tsv) . $lineSeparator;
	}

	/**
	 * Get two-dimensional array data from the given TSV text.
	 *
	 * @param string $tsv TSV text
	 * @return list<list<string>> Returns two-dimensional array data for the given TSV text
	 */
	public static function getTable(string $tsv): array
	{
		// Split the text into lines with all kinds of line separators
		$lines = preg_split('/(\r\n|\r|\n)+/', $tsv);
		$table = [];
		foreach ($lines as $line) {
			if ($line === '') {
				continue;
			}
			$columns = explode("\t", $line);
			$row = [];
			foreach ($columns as $value) {
				$row[] = self::unescapeValue($value);
			}
			$table[] = $row;
		}
		return $table;
	}

	/**
	 * Escape the literal value into the string.
	 *
	 * The value will be cast to string using `(string)$value`.
	 * Make sure all values are castable, e.g. all the classes have `__toString()` methods.
	 */
	public static function escapeValue(mixed $value): string
	{
		return str_replace(
			["\\", "\t", "\r", "\n"],
			['\\\\', '\t', '\r', '\n'],
			(string)$value,
		);
	}

	/**
	 * Unescape escaped string into the literal string value.
	 */
	public static function unescapeValue(string $string): string
	{
		// Naïve replace won’t work on complex mixed cases
		//return str_replace(
		//	['\t', '\r', '\n', '\\\\'],
		//	["\t", "\r", "\n", "\\"],
		//	$string,
		//);

		// Simple state machine will work
		$len = strlen($string);
		$result = [];
		for ($i = 0; $i < $len; ++$i) {
			$char = $string[$i];
			if ($char === "\\" && $i + 1 < $len) {
				$next = $string[$i + 1];
				switch ($next) {
					case '\\':
						$result[] = "\\";
						$i++;
						break;
					case 't':
						$result[] = "\t";
						$i++;
						break;
					case 'r':
						$result[] = "\r";
						$i++;
						break;
					case 'n':
						$result[] = "\n";
						$i++;
						break;
					default:
						$result[] = $char;
						break;
				}
				continue;
			}
			$result[] = $char;
		}
		return implode('', $result);
	}
}
