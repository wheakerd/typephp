<?php
declare(strict_types=1);

function batch_total(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $row) {
            $sum += $row['id'];
        }
    }
    return $sum;
}

function batch_items(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $row) {
            $sum += $row['qty'] * $row['price'];
        }
    }
    return $sum;
}

function batch_active(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $row) {
            if ($row['active']) {
                $sum += $row['qty'];
            }
        }
    }
    return $sum;
}

function batch_skip(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $row) {
            if (empty($row['active'])) {
                continue;
            }
            $sum += $row['id'];
        }
    }
    return $sum;
}

function batch_match(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $row) {
            if ($row['kind'] === 'red') {
                ++$sum;
            }
        }
    }
    return $sum;
}

function batch_pair(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $key => $row) {
            $sum += $key + $row['id'];
        }
    }
    return $sum;
}

function batch_project(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = $row['name'];
        }
        $sum += strlen($out[$i & 63]) + count($out);
    }
    return $sum;
}

function batch_index(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[$row['id']] = $row;
        }
        $sum += $out[$i & 63]['qty'] + count($out);
    }
    return $sum;
}

function batch_lookup(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[$row['name']] = $row['id'];
        }
        $sum += $out['item' . ($i & 63)] + count($out);
    }
    return $sum;
}

function batch_keyed(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $key => $row) {
            $out[$key] = $row['name'];
        }
        $sum += strlen($out[$i & 63]) + count($out);
    }
    return $sum;
}

function batch_filter(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            if ($row['active']) {
                $out[] = $row;
            }
        }
        $sum += $out[$i & 31]['id'] + count($out);
    }
    return $sum;
}

function batch_record(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = ['id' => $row['id'], 'name' => $row['name']];
        }
        $sum += $out[$i & 63]['id'] + count($out);
    }
    return $sum;
}

function batch_tuple(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = [$row['id'], $row['price']];
        }
        $sum += $out[$i & 63][0] + count($out);
    }
    return $sum;
}

function batch_group(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[$row['kind']][] = $row['id'];
        }
        $sum += $out['red'][$i & 31] + count($out);
    }
    return $sum;
}

function batch_subtotal(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = ['red' => 0, 'blue' => 0];
        foreach ($rows as $row) {
            $out[$row['kind']] += $row['qty'];
        }
        $sum += $out['blue'] + count($out);
    }
    return $sum;
}

function batch_upper(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = strtoupper($row['name']);
        }
        $sum += strlen($out[$i & 63]) + count($out);
    }
    return $sum;
}

function batch_tag(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = 'tag:' . $row['name'];
        }
        $sum += strlen($out[$i & 63]) + count($out);
    }
    return $sum;
}

function batch_label(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = $row['kind'] . ':' . $row['name'];
        }
        $sum += strlen($out[$i & 63]) + count($out);
    }
    return $sum;
}

function batch_format(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($rows as $row) {
            $out[] = $row['name'] . '-' . $row['id'];
        }
        $sum += strlen($out[$i & 63]) + count($out);
    }
    return $sum;
}

function batch_append(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $text = '';
        foreach ($rows as $row) {
            $text .= $row['name'];
        }
        $sum += strlen($text) + ord($text[$i & 31]);
    }
    return $sum;
}

function batch_csv(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $text = '';
        foreach ($rows as $row) {
            $text .= $row['name'] . ',';
        }
        $sum += strlen($text) + ord($text[$i & 31]);
    }
    return $sum;
}

function batch_html(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $text = '';
        foreach ($rows as $row) {
            $text .= '<b>' . $row['name'] . '</b>';
        }
        $sum += strlen($text) + ord($text[$i & 31]);
    }
    return $sum;
}

function batch_join(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $text = '';
        foreach ($rows as $row) {
            $text .= $row['kind'] . ':' . $row['name'] . ';';
        }
        $sum += strlen($text) + ord($text[$i & 31]);
    }
    return $sum;
}

function batch_prefix(array $rows, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($rows as $row) {
            if (str_starts_with($row['name'], 'item1')) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function measureBatch(string $case, array $rows, int $n): int
{
    return match ($case) {
        'total' => batch_total($rows, $n),
        'items' => batch_items($rows, $n),
        'active' => batch_active($rows, $n),
        'skip' => batch_skip($rows, $n),
        'match' => batch_match($rows, $n),
        'pair' => batch_pair($rows, $n),
        'project' => batch_project($rows, $n),
        'index' => batch_index($rows, $n),
        'lookup' => batch_lookup($rows, $n),
        'keyed' => batch_keyed($rows, $n),
        'filter' => batch_filter($rows, $n),
        'record' => batch_record($rows, $n),
        'tuple' => batch_tuple($rows, $n),
        'group' => batch_group($rows, $n),
        'subtotal' => batch_subtotal($rows, $n),
        'upper' => batch_upper($rows, $n),
        'tag' => batch_tag($rows, $n),
        'label' => batch_label($rows, $n),
        'format' => batch_format($rows, $n),
        'append' => batch_append($rows, $n),
        'csv' => batch_csv($rows, $n),
        'html' => batch_html($rows, $n),
        'join' => batch_join($rows, $n),
        'prefix' => batch_prefix($rows, $n),
    };
}

function main(int $argc, array $argv): void
{
    $rows = [];
    for ($i = 0; $i < 64; ++$i) {
        $rows[] = [
            'id' => $i, 'name' => 'item' . $i, 'qty' => 1 + $i % 5, 'price' => 10 + $i % 7,
            'active' => $i % 3 !== 0, 'kind' => $i % 2 ? 'red' : 'blue',
        ];
    }
    $n = (int)$argv[1];
    $cases = [
        'total', 'items', 'active', 'skip', 'match', 'pair', 'project', 'index',
        'lookup', 'keyed', 'filter', 'record', 'tuple', 'group', 'subtotal', 'upper',
        'tag', 'label', 'format', 'append', 'csv', 'html', 'join', 'prefix',
    ];
    foreach ($cases as $case) {
        measureBatch($case, $rows, 500);
        $start = hrtime(true);
        $checksum = measureBatch($case, $rows, $n);
        $elapsed = hrtime(true) - $start;
        echo $case, ' ', $checksum, ' ', $elapsed, "\n";
    }
}
