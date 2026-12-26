--TEST--
Computed array indices preserve snapshots, references, counter arithmetic and key types
--FILE--
<?php
declare(strict_types=1);

function updateBuckets(array $data, int $i): array
{
    $saved = $data[$i & 3];
    $data[$i % 4]++;
    $data[$i + 1] -= 2;
    $data[$i + 2] = ($data[$i + 2] ?? 10) + 3;
    $data[$i + 3] = ($data[$i + 3] ?? 1) - 4;
    $data[$i + 4] = ($data[$i + 4] ?? 0) + 1;
    $data[$i + 5] = ($data[$i + 5] ?? 0) + 1;
    return [$saved, $data, is_float($data[$i + 5])];
}

function rowEdges(mixed $row): array
{
    return [array_key_first($row), array_key_last($row)];
}

function testCounters(mixed $v): void
{
    $source = [&$v, 8, null, '9', 4 => null, PHP_INT_MAX];
    unset($source[4]);
    [$saved, $data, $overflow] = updateBuckets($source, 0);
    unset($data[5]);
    echo json_encode([$saved, $v, $source[1], $data, $overflow]), "\n";
}

function main(): void
{
    testCounters(5);
    $rows = [['id' => 10], ['id' => 20]];
    $i = 2;
    $row = $rows[$i % 2];
    $rows[0]['id'] = 30;
    $row['id']++;
    echo json_encode([$row, $rows]), "\n";

    $holes = [0, '01' => 2, -7 => 3, 'gone' => 4];
    unset($holes[0], $holes['gone']);
    echo json_encode([rowEdges($holes), rowEdges([]), rowEdges([1, 2])]), "\n";
    try {
        rowEdges('invalid');
    } catch (TypeError $e) {
        echo $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
[5,6,8,[6,6,13,5,1],true]
[{"id":11},[{"id":30},{"id":20}]]
[["01",-7],[null,null],[0,1]]
array_key_first(): Argument #1 ($array) must be of type array, string given
