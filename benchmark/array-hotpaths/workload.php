<?php
declare(strict_types=1);

function measureRows(string $case, int $n): int
{
    $rows = [];
    $ids = [];
    for ($i = 0; $i < 64; ++$i) {
        $rows[] = ['id' => $i, 'name' => $i % 2 ? 'orange' : ' Apple '];
        $ids[] = $i;
    }
    $counts = array_fill(0, 64, 0);
    $sum = 0;
    if ($case === 'read') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += $row['id'];
        }
    } elseif ($case === 'cast') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += (int)$row['id'];
        }
    } elseif ($case === 'key') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += array_key_exists('id', $row) ? 1 : 0;
        }
    } elseif ($case === 'coalesce') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += $row['id'] ?? 0;
        }
    } elseif ($case === 'check') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += isset($row['id']) ? 1 : 0;
        }
    } elseif ($case === 'type') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += is_string($row['name']) ? 1 : 0;
        }
    } elseif ($case === 'length') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += strlen($row['name']);
        }
    } elseif ($case === 'strict') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += $row['name'] === 'orange' ? 1 : 0;
        }
    } elseif ($case === 'trim') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += strlen(trim($row['name']));
        }
    } elseif ($case === 'contains') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += str_contains($row['name'], 'a') ? 1 : 0;
        }
    } elseif ($case === 'lower') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += strlen(strtolower($row['name']));
        }
    } elseif ($case === 'sub') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += strlen(substr($row['name'], 1, 3));
        }
    } elseif ($case === 'first') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += array_key_first($row) === 'id' ? 1 : 0;
        }
    } elseif ($case === 'packed') {
        for ($i = 0; $i < $n; ++$i) {
            $sum += $ids[$i & 63];
        }
    } elseif ($case === 'counter') {
        for ($i = 0; $i < $n; ++$i) {
            $counts[$i & 63]++;
        }
    } elseif ($case === 'inc') {
        for ($i = 0; $i < $n; ++$i) {
            $counts[$i & 63] += 1;
        }
    } elseif ($case === 'group') {
        for ($i = 0; $i < $n; ++$i) {
            $counts[$i & 63] = ($counts[$i & 63] ?? 0) + 1;
        }
    } elseif ($case === 'sum') {
        for ($i = 0; $i < $n; ++$i) {
            $sum += array_sum($ids);
        }
    } elseif ($case === 'membership') {
        for ($i = 0; $i < $n; ++$i) {
            $sum += in_array($i & 127, $ids, true) ? 1 : 0;
        }
    } elseif ($case === 'last') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $sum += array_key_last($row) === 'name' ? 1 : 0;
        }
    } elseif ($case === 'modulo') {
        for ($i = 0; $i < $n; ++$i) {
            $counts[$i % 61]++;
        }
    } elseif ($case === 'variable') {
        for ($i = 0; $i < $n; ++$i) {
            $k = $i % 61;
            $counts[$k] = ($counts[$k] ?? 0) + 1;
        }
    } elseif ($case === 'adjacent') {
        for ($i = 0; $i < $n; ++$i) {
            $k = $i % 63;
            $row = $rows[$k + 1];
            $sum += $row['id'];
        }
    } elseif ($case === 'histogram') {
        for ($i = 0; $i < $n; ++$i) {
            $row = $rows[$i & 63];
            $label = $row['name'];
            $counts[$label] = ($counts[$label] ?? 0) + 1;
        }
    }
    // Check the distribution as well as the total number of increments.
    $weight = 1;
    foreach ($counts as $value) {
        $sum += $weight * $value;
        ++$weight;
    }
    return $sum;
}

function main(int $argc, array $argv): void
{
    $n = (int)$argv[1];
    $cases = [
        'read', 'cast', 'key', 'coalesce', 'check', 'type', 'length', 'strict',
        'trim', 'contains', 'lower', 'sub', 'first', 'packed', 'counter', 'inc',
        'group', 'sum', 'membership', 'last', 'modulo', 'variable', 'adjacent', 'histogram',
    ];
    foreach ($cases as $case) {
        measureRows($case, 30000);
        $start = hrtime(true);
        $checksum = measureRows($case, $n);
        $elapsed = hrtime(true) - $start;
        echo $case, ' ', $checksum, ' ', $elapsed, "\n";
    }
}
