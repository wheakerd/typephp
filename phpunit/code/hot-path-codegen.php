<?php

function hotPathTrace(string $value): string
{
    return $value;
}

function hotPathIndices(array $rows, int $i, int $step): array
{
    $row = $rows[$i & 7];
    $rows[$i % 8]++;
    $rows[$i + 1] -= $step;
    $rows[$i + 2] = ($rows[$i + 2] ?? 0) + 1;
    $rows[$i] = ($rows[$i] ?? 10) - 2;
    return [array_key_first($row), array_key_last($row), $rows];
}

function hotPathEffectfulIndices(array $rows, int $i): array
{
    $row = $rows[$i++ % 8];
    $rows[$i++ & 7]++;
    $previous = $rows[$i + 1]++;
    return [$row, $previous, $rows, $i];
}

function hotPathArrayConcat(array $values, mixed $key, mixed $suffix, mixed $other): void
{
    $values['body'] .= $suffix;
    $values[$key] .= $suffix;
    $values['0'] .= $suffix;
    $result = ($values['body'] .= $suffix);
    $other['body'] .= $suffix;
}

function hotPathCodegen(int $limit): int
{
    $items = [];
    // Keep a runtime array read here; a literal [2] now folds to a constant.
    $other = [$limit];
    $value = 1;

    $items[0] = $value;
    $items[] = $value;
    $items[] = hotPathTrace('append');
    $appendResult = ($items[] = $value);
    $items[0] += $value;
    $items[0] += $other[0];
    $items[2] = $other[0];

    $assigned = ($items[1] = $value);
    $assigned += ($items[0] += $value);

    $safe = 'item-' . $limit;
    $ordered = hotPathTrace('left') . hotPathTrace('right');
    $length = strlen('item-' . $limit);

    while ($limit-- > 0) {
        ++$value;
    }

    return $assigned + $length + strlen($safe) + strlen($ordered) + $value;
}

function hotPathTypedReads(array $hash, string $str, bool $flag, int $fallback): void
{
    $hashValue = $hash['value'];
    $stringValue = $str[0];
    $arraySelection = $hash ?: null;
    $boolSelection = $flag ?: $fallback;

    // A compound left operand still needs the generic chain helper so the
    // array lookup is evaluated exactly once.
    $chainedSelection = $hash['value'] ?: $fallback;
}

function hotPathRows(array $rows, array $groups): array
{
    $sum = 0;
    $pairs = [];
    foreach ($rows as $index => $row) {
        $sum += $row['qty'] * $row['price'];
        $sum += $row['price'] - $row['qty'];
        $sum += $index + $row['qty'];
        $groups[$row['kind']] += $row['qty'];
        $pairs[] = [$row['qty'], $row['price']];
    }
    return [$sum, $groups, $pairs];
}

function hotPathGroupResult(array $groups, mixed $row): mixed
{
    return $groups[$row['kind']] += $row['qty'];
}

function hotPathCounters(array $values, mixed $key, int $step): void
{
    $values[$key]++;
    ++$values[$key];
    --$values[0];
    $values[$key]--;
    $values[$key] += $step;
    $values['count'] -= 2;

    $previous = $values[$key]++;
    $current = ++$values[$key];
    $result = ($values[$key] += 1);
    $values[$step++]++;
    $values[$key] += hotPathTrace('3');
    $values[$key] *= $step;
}
