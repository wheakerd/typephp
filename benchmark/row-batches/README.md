# Processing batches of associative rows

The 24 cases iterate over the same 64 rows with `foreach`. They measure
arithmetic, filtering, projection, indexing, grouping, string functions and
concatenation. Row construction and the 500 warm-up batches are outside
each timed region. The timed loops include output construction and checksums.

## Reproduce

Set `BASELINE` to the compiler from the first round of array optimizations.
Use the same workload file and Release PHPX for both builds. Follow the
serial build and memory controls in AGENTS.md for each command.

```sh
php "$BASELINE/bin/tpc.php" benchmark/row-batches/batches.php -O2 --job 1 --build-dir build/batches-before -o batches-before
php bin/tpc.php benchmark/row-batches/batches.php -O2 --job 1 --build-dir build/batches-after -o batches-after
taskset -c 2 python3 benchmark/array-hotpaths/compare.py ./batches-before ./batches-after --workload row-batches
```

Select an available CPU or omit `taskset`. The shared runner rotates the
execution order for nine rounds. Its default for this workload is 15,625
batches per case per round, or 1,000,000 rows. It checks every checksum and
exits nonzero if any optimized median exceeds 1.30 times the Zend median.

## Local measurement

WSL2 x86-64, i7-7700HQ, PHP 8.5.13 NTS, CLI OPcache enabled, JIT disabled,
GCC 13.3, TypePHP and PHPX at `-O2` without LTO. Both binaries loaded the
same PHPX shared library. The baseline includes the first round of
[array optimizations](../array-hotpaths/README.md) on top of `5146df02`.

| Case | Before / Zend | After / Zend |
| --- | ---: | ---: |
| `$out[$row['kind']] += $row['qty']` | 2.950 | 1.102 |
| `$sum += $row['qty'] * $row['price']` | 1.467 | 0.509 |
| `$out[$row['kind']][] = $row['id']` | 1.383 | 1.182 |
| `$sum += $key + $row['id']` | 1.328 | 0.552 |
| `$out[] = [$row['id'], $row['price']]` | 1.148 | 0.900 |
| `$out[] = 'tag:' . $row['name']` | 1.161 | 1.240 |

All 24 cases passed. The prefix concatenation control had the highest
optimized ratio. Results depend on row shapes, value types and host load.
