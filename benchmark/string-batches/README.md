# String processing in foreach loops

The 48 cases process 64 runtime strings with varying case, whitespace and
delimiter positions. Operations include search, slicing, byte offsets, prefix
checks, splitting, formatting and building arrays. Each case warms up with
500 batches. Timings include the loop and checksum, excluding input creation
and process startup.

## Reproduce

Set `BASELINE` to a checkout of `3c83795a`. Use this workload file for
both compilers and the same optimized PHPX library. Run each build under
the serial build and memory controls in AGENTS.md.

```sh
php "$BASELINE/bin/tpc.php" benchmark/string-batches/strings.php -O2 --job 1 --build-dir build/strings-before -o strings-before
php bin/tpc.php benchmark/string-batches/strings.php -O2 --job 1 --build-dir build/strings-after -o strings-after
taskset -c 2 python3 benchmark/array-hotpaths/compare.py ./strings-before ./strings-after --workload string-batches
```

Select an available CPU or omit `taskset`. The runner rotates engine order
over nine rounds, each with 15,625 batches per case (one million strings).
It rejects mismatched checksums, missing cases and optimized medians above
1.30 times the corresponding Zend median.

## Local results

WSL2 x86-64, i7-7700HQ, PHP 8.5.13 NTS, CLI OPcache enabled, JIT disabled,
GCC 13.3, TypePHP and PHPX at `-O2` without LTO. All 48 medians passed,
with 43 faster than Zend. The regex control had the highest ratio.
Timings depend on input distribution and system load.

| Expression | Before / Zend | After / Zend |
| --- | ---: | ---: |
| `isset($s[-1])` | 3.955 | 0.444 |
| `isset($s[3])` | 3.769 | 0.444 |
| `$s[-1] === '0'` | 2.048 | 0.369 |
| `$s[0] === 'A'` | 1.416 | 0.391 |
| `$out[] = $s[0]` | 1.229 | 0.679 |
| `substr($s, 0, strpos($s, '-'))` | 1.716 | 0.867 |
| `substr($s, 0, strrpos($s, '-'))` | 1.475 | 0.908 |
| `substr($s, strpos($s, '-') + 1)` | 1.632 | 0.861 |
| `substr($s, strrpos($s, '-') + 1)` | 1.635 | 0.935 |
| `strpos($s, '-') + 1` | 1.291 | 0.634 |
| `strncmp($s, 'Ab', 2) === 0` | 1.309 | 0.424 |
| `strncasecmp($s, 'ab', 2) === 0` | 1.214 | 0.408 |
| `strstr($s, 'Ab') !== false` | 1.061 | 0.422 |
| `strrpos($s, 'Ab') !== false` | 1.157 | 0.518 |
| `preg_match('/^Ab/', $s)` | 1.181 | 1.241 |

The timed slice cases have delimiters in every input. The PHPT cases
`delimiter-offsets` and `delimiter-coercion` separately cover misses,
binary strings, exceptions, overloaded offsets and strict argument checks.
