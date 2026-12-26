--TEST--
Delimiter search preserves strict type errors, multibyte matches and omitted arguments
--FILE--
<?php
declare(strict_types=1);

final class DelimiterText
{
    public int $calls = 0;

    public function __toString(): string
    {
        ++$this->calls;
        return 'key-value';
    }
}

function checkOffsets(mixed $s): void
{
    try {
        echo json_encode([
            substr($s, 0, strpos($s, '::')),
            substr($s, strrpos($s, '::') + 1),
            strpos($s, '::') + 1,
            strncmp($s, '12', 2) === 0,
            strncasecmp($s, 'KEY', 3) === 0,
            strstr($s, '::') === false,
        ]), "\n";
    } catch (TypeError $e) {
        echo $e->getMessage(), "\n";
    }
}

function main(): void
{
    checkOffsets('key::ab::cd');
    checkOffsets('12:::');
    checkOffsets('abc');
    checkOffsets(123);
    $text = new DelimiterText();
    checkOffsets($text);
    echo $text->calls, "\n";
}
?>
--EXPECT--
["key",":cd",4,false,true,false]
["12",":",3,true,false,false]
substr(): Argument #3 ($length) must be of type ?int, false given
strpos(): Argument #1 ($haystack) must be of type string, int given
strpos(): Argument #1 ($haystack) must be of type string, DelimiterText given
0
