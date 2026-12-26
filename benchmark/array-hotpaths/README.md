# Indexed rows, counters and string lengths

The workload exercises 24 loops over runtime arrays. Row cases load a row,
then consume one field or inspect a boundary key. Counter cases cover
computed and variable offsets, coalescing and a string-key histogram.
The final weighted sum checks the distribution of counter updates.

## Reproduce

Use the same workload source and optimized PHPX build for both compilers.
Pass the path to the baseline compiler as `$BASELINE`. Run builds under
the serial build and memory controls described in the repository's AGENTS.md.

```sh
php "$BASELINE/bin/tpc.php" benchmark/array-hotpaths/workload.php -O2 --job 1 --build-dir build/rows-before -o rows-before
php bin/tpc.php benchmark/array-hotpaths/workload.php -O2 --job 1 --build-dir build/rows-after -o rows-after
taskset -c 2 python3 benchmark/array-hotpaths/compare.py ./rows-before ./rows-after
```

On systems without CPU 2, select another available CPU or omit `taskset`.
The runner rotates execution order, validates every checksum and exits
nonzero if any after/Zend ratio exceeds 1.30. It uses nine rounds of
1,000,000 iterations by default. Each case warms up for 30,000 iterations.
The timer covers the workload call, including array construction and
checksum, and excludes process startup. Each ratio divides the corresponding
median wall times. Use `--php`, `--rounds` and `--iterations` to change the run.

## Local measurement

Baseline `5146df02`, WSL2 x86-64, i7-7700HQ, PHP 8.5.13 NTS, Zend CLI
OPcache on and JIT off, GCC 13.3, TypePHP and PHPX at `-O2` without LTO.
Both binaries loaded the same PHPX shared library. All 24 medians were
within the target in the nine-round run. Timing varies with host load.

| Workload | Before / Zend | After / Zend |
| --- | ---: | ---: |
| `$counts[$i & 63]++` | 1.556 | 0.295 |
| `$counts[$i & 63] += 1` | 0.814 | 0.212 |
| `$counts[$i % 61]++` | 1.053 | 0.492 |
| Computed key, `($counts[$i & 63] ?? 0) + 1` and store | 2.389 | 0.798 |
| Variable key, `($counts[$k] ?? 0) + 1` and store | 1.025 | 0.813 |
| Row load and `array_key_first($row) === 'id'` | 1.579 | 1.106 |
| Row load and `array_key_last($row) === 'name'` | 1.520 | 1.035 |
| Row load and `strlen(trim($row['name']))` | 1.120 | 0.619 |
| Row load and `strlen(strtolower($row['name']))` | 0.865 | 0.435 |
| Row load and `strlen(substr($row['name'], 1, 3))` | 0.939 | 0.399 |

The remaining cases include controls for packed reads, `array_sum` and
strict `in_array`. These results apply to the measured loops and build
configuration. They do not establish a bound for an entire application.
