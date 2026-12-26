--TEST--
Row field math and counts evaluate overloaded reads and effectful operands exactly once
--FILE--
<?php
declare(strict_types=1);

final class ValueRecord implements ArrayAccess, Countable
{
    public function offsetGet(mixed $key): mixed { echo "get $key\n"; return $key === 'x' ? 8 : 2; }
    public function offsetExists(mixed $key): bool { throw new Exception('unexpected probe'); }
    public function offsetSet(mixed $key, mixed $value): void {}
    public function offsetUnset(mixed $key): void {}
    public function count(): int { echo "count\n"; return 7; }
}

function countEffects(): int { echo "effect\n"; return 11; }

function fieldMath(array $rows): void
{
    foreach ($rows as $row) {
        echo json_encode([
            count($row),
            max(1, $row['x']), min(max(1, $row['x']), 6),
            max(0, min($row['y'], 4)), abs($row['x'] - $row['y']),
        ]), "\n";
    }
}

function invalidRows(array $rows): void
{
    foreach ($rows as $row) {
        try { var_dump(count(array_slice($row, 1))); } catch (TypeError $e) { echo "slice\n"; }
        try { var_dump(count(array_values($row))); } catch (TypeError $e) { echo "values\n"; }
        try { var_dump(array_search(3, $row, true) === false); } catch (TypeError $e) { echo "search\n"; }
        try { var_dump(in_array('abc', $row, true)); } catch (TypeError $e) { echo "member\n"; }
        try { var_dump(array_sum($row)); } catch (TypeError $e) { echo "sum\n"; }
    }
}

function main(): void
{
    runChecks(3);
}

function runChecks(mixed $x): void
{
    fieldMath([['x' => &$x, 'y' => 7], ['x' => '8', 'y' => 3.5], new ValueRecord()]);
    invalidRows([new ValueRecord()]);
    foreach ([['k' => 1]] as $row) {
        var_dump(count($row + ['k' => countEffects()]));
        var_dump(count(array_merge($row, ['k' => countEffects()])));
    }
}
?>
--EXPECT--
[2,3,3,4,4]
[2,"8",6,3.5,4.5]
count
get x
get x
get y
get x
get y
[7,8,6,2,6]
slice
values
search
member
sum
effect
int(1)
effect
int(1)
