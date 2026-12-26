<?php
namespace {
    function offsetTests(mixed $s, int $offset): array {
        return [
            $s[-1] === 'x',
            isset($s[$offset]),
            strncmp($s, 'id', 2) === 0,
            0 !== strncasecmp($s, 'id', 2),
            strstr($s, ':') !== false,
            strrpos($s, ':') === false,
            substr($s, 0, strpos($s, ':')),
            substr($s, strrpos($s, ':') + 1),
        ];
    }

    function otherOffsets(mixed $s, int $n): array {
        return [
            $s[$n++] === 'x',
            $s[0] === 'xx',
            strncmp($s, 'id', 1) === 0,
            strncasecmp($s, 'id', $n) === 0,
            strrpos($s, ':') === 0,
            substr($s, 0, strpos($s, ':', 1)),
            substr($s, strrpos($s, '') + 1),
        ];
    }

    function literalTests(mixed $v, int $offset, int $length): array {
        return [
            substr($v, $offset, $length) === "a\0b",
            'ok' != substr($v['key'], -2),
            trim($v->name) !== '',
            'POST' == strtoupper($v),
            strtolower($v) === 'post',
            stripos($v, 'tag') !== false,
            0 === stripos($v, 'tag'),
        ];
    }

    function methodTests(string $s): array {
        return [
            $s->substr(1, 3) == 'age',
            $s->trim() === 'all',
            $s->lower() === 'low',
            'HIGH' !== $s->upper(),
            $s->iIndexOf('a') === 0,
        ];
    }

    function originalTests(mixed $v, int $n): array {
        return [
            substr($v, 0, 3) == '0e1',
            '01' != trim($v),
            strtolower($v) == '12',
            strtoupper($v) === 'post',
            strtolower($v) !== 'Post',
            trim($v, 'x') === '',
            substr($v, $n++, 3) === 'key',
            substr($v->value, $n) === 'end',
            stripos($v, 'a') == 0,
            stripos($v, 'a', 1) === false,
        ];
    }
}
namespace PredicateShadow {
    function trim(string $s): string { return 'app'; }
    function strpos(string $s, string $needle): int { return 0; }
    function strncmp(string $s, string $prefix, int $width): int { return 1; }
    function tests(string $s): array {
        return [
            trim($s) === 'app', substr($s, 1) == 'ok', strtolower($s) === 'ok',
            substr($s, strpos($s, '-') + 1), strncmp($s, 'id', 2) === 0,
        ];
    }
}
