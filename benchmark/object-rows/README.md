# Object rows inside foreach

Each case accumulates a value from 64 objects per batch. The data contains
nullable discounts, nested objects and array properties. The timer covers
building the rows once, traversing them and computing the checksum. Each
case warms up for 500 batches before measurement.

## Reproduce

Set `BASELINE` to a checkout of `69829599` and use the same optimized PHPX
for both compilers. Apply the serial build and memory controls in AGENTS.md.

```sh
php "$BASELINE/bin/tpc.php" benchmark/object-rows/workload.php -O2 --job 1 --build-dir build/objects-before -o objects-before
php bin/tpc.php benchmark/object-rows/workload.php -O2 --job 1 --build-dir build/objects-after -o objects-after
taskset -c 2 python3 benchmark/array-hotpaths/compare.py ./objects-before ./objects-after --workload object-rows
```

Choose an available CPU or omit `taskset`. The runner rotates the three
engines over nine rounds of 15,625 batches per case (one million rows).
It checks all 24 checksums every round and fails if any optimized median
exceeds 1.30 times the Zend median.

## Local results

WSL2 x86-64, i7-7700HQ, PHP 8.5.13 NTS with CLI OPcache enabled and JIT
disabled, GCC 13.3, TypePHP and PHPX at `-O2` without LTO. The table shows
median elapsed times in milliseconds and ratios computed before rounding.
Results depend on object layout, value types and host load.

| Case | Expression added to `$sum` | Before ms | After ms | Zend ms | Before / Zend | After / Zend |
| --- | --- | ---: | ---: | ---: | ---: | ---: |
| read | `$row->qty` | 11.55 | 11.27 | 16.27 | 0.710 | 0.693 |
| pair | `$row->qty + $row->price` | 24.28 | 23.97 | 21.68 | 1.120 | 1.106 |
| price | `$row->qty * $row->price` | 30.79 | 25.36 | 21.09 | 1.460 | 1.202 |
| delta | `$row->price - $row->qty` | 32.65 | 24.54 | 21.93 | 1.489 | 1.119 |
| score | `$row->qty * 2` | 24.66 | 15.13 | 19.22 | 1.283 | 0.787 |
| getter | `$row->quantity()` | 25.78 | 22.78 | 29.68 | 0.869 | 0.768 |
| method | `$row->amount()` | 44.78 | 41.94 | 38.10 | 1.175 | 1.101 |
| arg | `$row->scaled(2)` | 37.69 | 33.02 | 37.21 | 1.013 | 0.887 |
| safe | `$row?->qty ?? 0` | 18.44 | 16.58 | 19.10 | 0.966 | 0.868 |
| isset | `(int)isset($row->discount)` | 20.32 | 18.37 | 34.36 | 0.591 | 0.535 |
| empty | `(int)empty($row->discount)` | 21.57 | 20.33 | 28.66 | 0.753 | 0.709 |
| coalesce | `$row->discount ?? 0` | 17.98 | 16.25 | 18.41 | 0.977 | 0.883 |
| fallback | `$row->discount ?? $row->price` | 48.13 | 22.97 | 20.43 | 2.356 | 1.124 |
| optional | `$row->category?->id ?? 0` | 28.45 | 26.57 | 24.23 | 1.174 | 1.097 |
| nested | `$row->category->id ?? 0` | 27.65 | 28.39 | 24.75 | 1.117 | 1.147 |
| condition | `$row->active ? $row->qty : 0` | 33.80 | 22.61 | 18.99 | 1.780 | 1.191 |
| equal | `(int)($row->kind === 'red')` | 18.42 | 15.11 | 26.89 | 0.685 | 0.562 |
| limit | `(int)($row->qty > 5)` | 16.86 | 14.44 | 23.94 | 0.704 | 0.603 |
| null | `(int)($row->discount !== null)` | 14.45 | 14.28 | 22.07 | 0.655 | 0.647 |
| length | `strlen($row->name)` | 17.30 | 16.77 | 18.46 | 0.937 | 0.908 |
| starts | `(int)str_starts_with($row->name, 'item1')` | 30.28 | 29.37 | 35.74 | 0.847 | 0.822 |
| array | `$row->meta['id']` | 41.69 | 28.28 | 25.49 | 1.635 | 1.109 |
| index | `$row->meta['id'] ?? 0` | 35.96 | 37.21 | 31.42 | 1.145 | 1.184 |
| type | `(int)($row instanceof CartLine)` | 8.69 | 9.22 | 19.83 | 0.438 | 0.465 |
