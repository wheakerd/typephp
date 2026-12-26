<?php
declare(strict_types=1);

function strings_length(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            $sum += strlen($s);
        }
    }
    return $sum;
}

function strings_trim(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = trim($s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_lower(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = strtolower($s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_normalize(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = strtolower(trim($s));
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_slice(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = substr($s, 1, 4);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_replace(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = str_replace('-', '_', $s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_split(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = explode('-', $s)[1];
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_first(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = explode('-', $s, 2)[0];
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_last(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = substr($s, strrpos($s, '-') + 1);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_parts(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            [$a, $b] = explode('-', $s, 2);
            $sum += strlen($a) + strlen($b);
        }
    }
    return $sum;
}

function strings_contains(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (str_contains($s, 'Ab')) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_start(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (str_starts_with($s, 'Ab')) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_ends(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (str_ends_with($s, '0')) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_pos(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (strpos($s, 'Ab') !== false) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_ignore(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (stripos($s, 'ab') !== false) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_char(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if ($s[0] === 'A') {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_ord(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            $sum += ord($s[0]);
        }
    }
    return $sum;
}

function strings_compare(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (strncmp($s, 'Ab', 2) === 0) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_regex(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (preg_match('/^Ab/', $s)) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_concat(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = 'key:' . $s;
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_build(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $text = '';
        foreach ($values as $s) {
            $text .= $s . ',';
        }
        $sum += strlen($text) + ord($text[$i & 31]);
    }
    return $sum;
}

function strings_key(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[strtolower($s)] = true;
        }
        $sum += strlen(array_key_last($out)) + count($out);
    }
    return $sum;
}

function strings_join(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = implode(':', explode('-', $s));
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_repeat(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = str_repeat($s, 2);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_before(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = substr($s, 0, strpos($s, '-'));
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_domain(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = substr($s, strpos($s, '-') + 1);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_base(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = substr($s, 0, strrpos($s, '-'));
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_includes(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (strrpos($s, 'Ab') !== false) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_suffix(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (substr($s, -1) === '0') {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_bracket(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if ($s[-1] === '0') {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_prefix(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (substr($s, 0, 2) === 'Ab') {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_casecmp(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (strncasecmp($s, 'ab', 2) === 0) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_starts(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (strpos($s, 'Ab') === 0) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_fchar(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = $s[0];
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_count(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            $sum += substr_count($s, '-');
        }
    }
    return $sum;
}

function strings_reverse(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = strrev($s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_format(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = sprintf('id:%s', $s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_space(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = trim(strtolower($s));
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_path(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = basename($s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_encode(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = rawurlencode($s);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_scan(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = strstr($s, '-', true);
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_strtr(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        $out = [];
        foreach ($values as $s) {
            $out[] = strtr($s, '-', '_');
        }
        $sum += strlen($out[$i & 63]) + ord($out[$i & 63][0]) + count($out);
    }
    return $sum;
}

function strings_num(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            $sum += (int)substr($s, 2);
        }
    }
    return $sum;
}

function strings_position(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            $sum += strpos($s, '-') + 1;
        }
    }
    return $sum;
}

function strings_issetLast(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (isset($s[-1])) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_strstr(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (strstr($s, 'Ab') !== false) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_isset(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            if (isset($s[3])) {
                ++$sum;
            }
        }
    }
    return $sum;
}

function strings_fields(array $values, int $n): int
{
    $sum = 0;
    for ($i = 0; $i < $n; ++$i) {
        foreach ($values as $s) {
            $sum += count(explode('-', $s));
        }
    }
    return $sum;
}

function measureStrings(string $case, array $values, int $n): int
{
    return match ($case) {
        'length' => strings_length($values, $n),
        'trim' => strings_trim($values, $n),
        'lower' => strings_lower($values, $n),
        'normalize' => strings_normalize($values, $n),
        'slice' => strings_slice($values, $n),
        'replace' => strings_replace($values, $n),
        'split' => strings_split($values, $n),
        'first' => strings_first($values, $n),
        'last' => strings_last($values, $n),
        'parts' => strings_parts($values, $n),
        'contains' => strings_contains($values, $n),
        'start' => strings_start($values, $n),
        'ends' => strings_ends($values, $n),
        'pos' => strings_pos($values, $n),
        'ignore' => strings_ignore($values, $n),
        'char' => strings_char($values, $n),
        'ord' => strings_ord($values, $n),
        'compare' => strings_compare($values, $n),
        'regex' => strings_regex($values, $n),
        'concat' => strings_concat($values, $n),
        'build' => strings_build($values, $n),
        'key' => strings_key($values, $n),
        'join' => strings_join($values, $n),
        'repeat' => strings_repeat($values, $n),
        'before' => strings_before($values, $n),
        'domain' => strings_domain($values, $n),
        'base' => strings_base($values, $n),
        'includes' => strings_includes($values, $n),
        'suffix' => strings_suffix($values, $n),
        'bracket' => strings_bracket($values, $n),
        'prefix' => strings_prefix($values, $n),
        'casecmp' => strings_casecmp($values, $n),
        'starts' => strings_starts($values, $n),
        'fchar' => strings_fchar($values, $n),
        'count' => strings_count($values, $n),
        'reverse' => strings_reverse($values, $n),
        'format' => strings_format($values, $n),
        'space' => strings_space($values, $n),
        'path' => strings_path($values, $n),
        'encode' => strings_encode($values, $n),
        'scan' => strings_scan($values, $n),
        'strtr' => strings_strtr($values, $n),
        'num' => strings_num($values, $n),
        'position' => strings_position($values, $n),
        'issetLast' => strings_issetLast($values, $n),
        'strstr' => strings_strstr($values, $n),
        'isset' => strings_isset($values, $n),
        'fields' => strings_fields($values, $n),
    };
}

function main(int $argc, array $argv): void
{
    $values = [];
    for ($i = 0; $i < 64; ++$i) {
        $values[] = ($i % 2 ? 'Ab' : ' cd') . $i . '-SKU-' . ($i * 5) . ($i % 3 ? '' : ' ');
    }
    $n = (int)$argv[1];
    $cases = [
        'length', 'trim', 'lower', 'normalize', 'slice', 'replace', 'split', 'first',
        'last', 'parts', 'contains', 'start', 'ends', 'pos', 'ignore', 'char',
        'ord', 'compare', 'regex', 'concat', 'build', 'key', 'join', 'repeat',
        'before', 'domain', 'base', 'includes', 'suffix', 'bracket', 'prefix', 'casecmp',
        'starts', 'fchar', 'count', 'reverse', 'format', 'space', 'path', 'encode',
        'scan', 'strtr', 'num', 'position', 'issetLast', 'strstr', 'isset', 'fields',
    ];
    foreach ($cases as $case) {
        measureStrings($case, $values, 500);
        $start = hrtime(true);
        $checksum = measureStrings($case, $values, $n);
        $elapsed = hrtime(true) - $start;
        echo $case, ' ', $checksum, ' ', $elapsed, "\n";
    }
}
