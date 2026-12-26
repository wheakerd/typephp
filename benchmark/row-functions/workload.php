<?php
declare(strict_types=1);

function measureCollections(string $case, int $n): int
{
    $rows = [];
    for ($i = 0; $i < 64; ++$i) {
        $rows[] = ['id' => $i, 'qty' => $i % 13, 'cost' => $i % 5];
    }
    $sum = 0;
    if ($case === 'count') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count($row);
            }
        }
    } elseif ($case === 'values') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count(array_values($row));
            }
        }
    } elseif ($case === 'keys') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count(array_keys($row));
            }
        }
    } elseif ($case === 'max') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += max($row);
            }
        }
    } elseif ($case === 'min') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += min($row);
            }
        }
    } elseif ($case === 'sum') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += array_sum($row);
            }
        }
    } elseif ($case === 'product') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += array_product($row);
            }
        }
    } elseif ($case === 'filter') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count(array_filter($row));
            }
        }
    } elseif ($case === 'map') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += array_sum(array_map('abs', $row));
            }
        }
    } elseif ($case === 'join') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += strlen(implode(',', $row));
            }
        }
    } elseif ($case === 'list') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)array_is_list($row);
            }
        }
    } elseif ($case === 'member') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)in_array(3, $row, true);
            }
        }
    } elseif ($case === 'search') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)(array_search(3, $row, true) !== false);
            }
        }
    } elseif ($case === 'exists') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)array_key_exists('qty', $row);
            }
        }
    } elseif ($case === 'keysIn') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)in_array('qty', array_keys($row), true);
            }
        }
    } elseif ($case === 'first') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += array_values($row)[0];
            }
        }
    } elseif ($case === 'name') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += strlen(array_keys($row)[1]);
            }
        }
    } elseif ($case === 'merge') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count(array_merge($row, ['x' => 1]));
            }
        }
    } elseif ($case === 'union') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count($row + ['x' => 1]);
            }
        }
    } elseif ($case === 'slice') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count(array_slice($row, 1));
            }
        }
    } elseif ($case === 'positive') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += count(array_filter($row, static fn($v) => $v > 1));
            }
        }
    } elseif ($case === 'clamp') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += max(1, $row['qty']);
            }
        }
    } elseif ($case === 'bounds') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += min(8, max(1, $row['qty']));
            }
        }
    } elseif ($case === 'abs') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += abs($row['qty'] - $row['cost']);
            }
        }
    }
    return $sum;
}

function main(int $argc, array $argv): void
{
    $n = (int)$argv[1];
    $cases = [
        'count', 'values', 'keys', 'max', 'min', 'sum', 'product', 'filter',
        'map', 'join', 'list', 'member', 'search', 'exists', 'keysIn', 'first',
        'name', 'merge', 'union', 'slice', 'positive', 'clamp', 'bounds', 'abs',
    ];
    foreach ($cases as $case) {
        measureCollections($case, 500);
        $start = hrtime(true);
        $checksum = measureCollections($case, $n);
        $elapsed = hrtime(true) - $start;
        echo $case, ' ', $checksum, ' ', $elapsed, "\n";
    }
}
