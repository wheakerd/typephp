# Array functions inside foreach

Each case processes 64 runtime rows per batch. Each row is an associative
array with three integer fields. The cases cover counts, membership, key
inspection, reductions, filtering and bounds on individual fields. The
timer includes input setup, traversal and the checksum. A 500-batch warm-up
precedes each measurement.

## Reproduce

Set `BASELINE` to a checkout of `8af1b2af` and use the same optimized
PHPX for both compilers. Run each command under the serial build and
memory controls in AGENTS.md.

```sh
php "$BASELINE/bin/tpc.php" benchmark/row-functions/workload.php -O2 --job 1 --build-dir build/functions-before -o functions-before
php bin/tpc.php benchmark/row-functions/workload.php -O2 --job 1 --build-dir build/functions-after -o functions-after
taskset -c 2 python3 benchmark/array-hotpaths/compare.py ./functions-before ./functions-after --workload row-functions
```

Choose an available CPU or omit `taskset`. The runner rotates execution
order over nine rounds of 15,625 batches per case (one million rows).
It checks every checksum, requires 24 cases and fails if any optimized
median exceeds 1.30 times the Zend median.

## Local results

WSL2 x86-64, i7-7700HQ, PHP 8.5.13 NTS with CLI OPcache enabled and JIT
disabled, GCC 13.3, TypePHP and PHPX at `-O2` without LTO. Ratios below
divide the corresponding median times. Timing depends on row size, types
and host load.

| Case | Expression | Before / Zend | After / Zend |
| --- | --- | ---: | ---: |
| count | `count($row)` | 1.074 | 0.844 |
| values | `count(array_values($row))` | 1.154 | 0.170 |
| keys | `count(array_keys($row))` | 1.157 | 0.148 |
| max | `max($row)` | 1.048 | 0.284 |
| min | `min($row)` | 1.039 | 0.268 |
| sum | `array_sum($row)` | 1.112 | 0.443 |
| product | `array_product($row)` | 1.244 | 0.426 |
| filter | `count(array_filter($row))` | 1.286 | 0.495 |
| map | `array_sum(array_map('abs', $row))` | 1.264 | 0.079 |
| join | `strlen(implode(',', $row))` | 0.995 | 1.050 |
| list | `(int)array_is_list($row)` | 0.448 | 0.502 |
| member | `(int)in_array(3, $row, true)` | 1.381 | 0.405 |
| search | `(int)(array_search(3, $row, true) !== false)` | 1.253 | 0.323 |
| exists | `(int)array_key_exists('qty', $row)` | 0.695 | 0.598 |
| keysIn | `(int)in_array('qty', array_keys($row), true)` | 0.886 | 0.880 |
| first | `array_values($row)[0]` | 1.105 | 1.047 |
| name | `strlen(array_keys($row)[1])` | 1.691 | 0.156 |
| merge | `count(array_merge($row, ['x' => 1]))` | 1.361 | 0.195 |
| union | `count($row + ['x' => 1])` | 1.876 | 0.248 |
| slice | `count(array_slice($row, 1))` | 1.711 | 0.159 |
| positive | `count(array_filter($row, static fn($v) => $v > 1))` | 1.119 | 1.130 |
| clamp | `max(1, $row['qty'])` | 1.491 | 0.710 |
| bounds | `min(8, max(1, $row['qty']))` | 2.100 | 0.583 |
| abs | `abs($row['qty'] - $row['cost'])` | 1.894 | 0.862 |

These timings cover the integer inputs above. The PHPT tests
`row-builtins` and `row-builtin-effects` also check missing buckets,
references, mixed types, NaN diagnostics, arithmetic overflow, overloaded
reads and callbacks against Zend PHP.
