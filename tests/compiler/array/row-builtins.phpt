--TEST--
Loop-local array builtins preserve key order, strict membership, references and overflow
--FILE--
<?php
declare(strict_types=1);

function inspectRecords(array $records): void
{
    foreach ($records as $row) {
        echo json_encode([
            count($row), count(array_keys($row)), count(array_values($row)),
            count(array_filter($row)), count(array_slice($row, -3, -1)),
            count(array_slice($row, 2)), count($row + ['x' => 1]),
            count(array_merge($row, ['x' => 1])),
            in_array(3, $row, true), in_array('3', $row, true),
            array_search(3, $row, true) !== false, false === array_search('3', $row, true),
        ]), "\n";
        if (count($row) > 1) {
            try { var_dump(strlen(array_keys($row)[1])); }
            catch (TypeError $e) { echo "integer key\n"; }
        }
    }
}

function reduceRecords(array $records): void
{
    foreach ($records as $row) {
        echo json_encode([min($row), max($row), array_sum($row), array_product($row)]), "\n";
    }
}

function absoluteSums(array $records): void
{
    foreach ($records as $row) {
        var_dump(array_sum(array_map('abs', $row)));
    }
}

function largeValues(array $records): void
{
    foreach ($records as $row) {
        var_dump(is_float(array_sum($row)), is_float(array_product($row)),
            is_float(abs($row['a'] - $row['b'])), is_float(array_sum(array_map('abs', $row))));
    }
}

function main(): void
{
    runChecks(3);
}

function runChecks(mixed $n): void
{
    $holes = ['x' => 0, 'removed' => 0, 'last' => &$n, 'y' => 4];
    unset($holes['removed']);
    inspectRecords([[], [3, 5], ['a' => '3', 'ab' => '0', 'c' => null], $holes, ['' => 3, 9 => false]]);
    reduceRecords([['one' => -2, 'two' => 4], $holes, [1, '3', 2], [1.5, 2]]);
    absoluteSums([[], [-1, 2, -4], [-1.5, 3]]);
    largeValues([['a' => PHP_INT_MAX, 'b' => 2], ['a' => PHP_INT_MIN, 'b' => 1]]);
    try { reduceRecords([[]]); } catch (ValueError $e) { echo "empty min\n"; }
    absoluteSums([['2']]);
    try { absoluteSums([[[]]]); } catch (TypeError $e) { echo "invalid abs\n"; }
    $warnings = 0;
    set_error_handler(function (int $level, string $message, string $file, int $line) use (&$warnings): bool {
        ++$warnings;
        return true;
    });
    foreach ([[NAN, new stdClass(), 0, '0']] as $row) {
        var_dump(count(array_filter($row)));
    }
    restore_error_handler();
    var_dump($warnings === (PHP_VERSION_ID >= 80500 ? 1 : 0));
    var_dump($n);
}
?>
--EXPECT--
[0,0,0,0,0,0,1,1,false,false,false,true]
[2,2,2,2,1,0,3,3,true,false,true,true]
integer key
[3,3,3,1,2,1,4,4,false,true,false,false]
int(2)
[3,3,3,2,2,1,3,3,true,false,true,true]
int(4)
[2,2,2,1,1,0,3,3,true,false,true,true]
integer key
[-2,4,2,-8]
[0,4,7,0]
[1,"3",6,6]
[1.5,2,3.5,3]
int(0)
int(7)
float(4.5)
bool(true)
bool(true)
bool(false)
bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
empty min
int(2)
invalid abs
int(2)
bool(true)
int(3)
