--TEST--
Row arithmetic and grouped updates preserve reads, numeric conversions and aliases
--FILE--
<?php
declare(strict_types=1);

final class TraceRow implements ArrayAccess
{
    public string $trace = '';
    public string $key = 'a';

    public function offsetGet(mixed $offset): mixed
    {
        $this->trace .= $offset;
        if ($offset === 'k') {
            return $this->key;
        }
        if ($offset === 'x') {
            $this->key = 'b';
            return 3;
        }
        return 7;
    }

    public function offsetExists(mixed $offset): bool { throw new Exception('unexpected isset'); }
    public function offsetSet(mixed $offset, mixed $value): void {}
    public function offsetUnset(mixed $offset): void {}
}

function summarizeRows(array $rows, array $groups): void
{
    $total = 0;
    $delta = 0;
    $numbered = 0;
    $pairs = [];
    foreach ($rows as $index => $row) {
        $total += $row['x'] * $row['y'];
        $delta += $row['y'] - $row['x'];
        $numbered += $index + $row['x'];
        $pairs[] = [$row['x'], $row['y']];
        $groups[$row['k']] += $row['x'];
        $groups[$row['k']] -= $row['y'];
    }
    echo json_encode([$total, $delta, $numbered, $pairs, $groups]), "\n";
}

function changeKey(array &$row): int
{
    $row['k'] = 'b';
    return 4;
}

function changeIndex(string &$key): string
{
    $key = 'b';
    return 'x';
}

function checkGroups(mixed $ref): void
{
    $groups = ['a' => &$ref, 'b' => 9, 1 => 5, '01' => 2];
    summarizeRows([
        ['k' => 'a', 'x' => 2, 'y' => 1],
        ['k' => 'b', 'x' => '3', 'y' => 6],
        ['k' => '1', 'x' => 5, 'y' => 2],
        ['k' => '01', 'x' => 8, 'y' => 3],
    ], $groups);
    echo json_encode([$ref, $groups]), "\n";

    $row = ['k' => 'a'];
    $groups[$row['k']] += changeKey($row);
    echo json_encode([$ref, $groups, $row]), "\n";

    $key = 'a';
    $row = ['x' => 4];
    $groups[$key] += $row[changeIndex($key)];
    echo json_encode([$ref, $groups, $row]), "\n";

    $rowObject = new TraceRow();
    summarizeRows([$rowObject], ['a' => 10, 'b' => 10]);
    echo $rowObject->trace, "\n";
}

function main(): void
{
    checkGroups(10);
    $row = ['k' => 0, 'x' => 1];
    $totals = [PHP_INT_MAX];
    $totals[$row['k']] += $row['x'];
    var_dump(is_float($totals[0]));
    try {
        summarizeRows([['x' => [], 'y' => 2]], []);
    } catch (TypeError $e) {
        echo $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
[54,-6,24,[[2,1],["3",6],[5,2],[8,3]],{"a":11,"b":6,"1":8,"01":7}]
[11,{"a":11,"b":9,"1":5,"01":2}]
[15,{"a":15,"b":9,"1":5,"01":2},{"k":"b"}]
[15,{"a":15,"b":13,"1":5,"01":2},{"x":4}]
[21,4,3,[[3,7]],{"a":10,"b":6}]
xyyxxxykxky
bool(true)
Unsupported operand types: array * int
