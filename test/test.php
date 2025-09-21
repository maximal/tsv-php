<?php

require __DIR__ . '/../src/Tsv.php';

use Maximal\Tsv\Tsv;

$escapeTests = [
	"\t",
	"\r",
	"\n",
	"\\",
	"\\\t\"\'",
	"\r\n\r\n\\\\t\"\\'",
	"\r\n\r\n\\\\\\t\"\'",
	"\r\n\r\n\\\\t\"\\'\\",
];

$forJson = [
	'message_1' => "text \n\n\r\n\t indented",
	'message_2' => "text \\n\\n\\r\\n\\t indented",
	'message_3' => "text \n\\n\r\\n\\t\t indented",
];

$tables = [
	// Mixed escape sequences
	[
		[1, 2, 3, 4, 5],
		[1.1, 2.2, 3.3, 4.4, 5.5],
		['string', 'not all', 3, 4],
		['escape', "tab\ttab", "r\rr", "r\nr", "slash\\slash"],
		['escape', "l\r\nl", "\\\\", "\t\t", "\r\r\r"],
		['escape', "l\r\nl", "\\\\", "\r\n\r\n\\\\t\"\\'\\", "t\t\\t"],
	],
	// JSON test
	[
		['Number', 'JSON'],
		[1, json_encode($forJson, JSON_THROW_ON_ERROR)],
	],
];

$failed = 0;

// Escaping tests
foreach ($escapeTests as $escapeTest) {
	$escaped = Tsv::escapeValue($escapeTest);
	$unescaped = Tsv::unescapeValue($escaped);
	if ($unescaped !== $escapeTest) {
		echo 'Failed: `', $escapeTest, '` → `', $escaped, '` → `', $unescaped, '`', PHP_EOL;
		$failed++;
	}
}


// Whole table tests
$tsvTexts = [];
foreach ($tables as $table) {
	$tsv = Tsv::getTsv($table);
	$tsvTable = Tsv::getTable($tsv);
	$tsvTableToTsv = Tsv::getTsv($tsvTable);
	$tsvTexts[] = $tsv;

	if ($tsv !== $tsvTableToTsv) {
		echo 'Failed:', PHP_EOL;
		echo '`', $tsv, '`', PHP_EOL;
		echo '`', $tsvTableToTsv, '`', PHP_EOL;
		$failed++;
	}
}


echo 'Complex escape: `', Tsv::escapeValue("\r\n\r\n\\\\\\t\"\'"), '`', PHP_EOL, PHP_EOL;
echo 'Table:', PHP_EOL, var_export($tables[count($tables) - 1], true), PHP_EOL, PHP_EOL;
echo 'TSV:', PHP_EOL, $tsvTexts[count($tsvTexts) - 1];
