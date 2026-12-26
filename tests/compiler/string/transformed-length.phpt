--TEST--
Byte lengths of transformed strings preserve bounds, binary data and builtin errors
--FILE--
<?php
declare(strict_types=1);

function lengths(mixed $text, int $value, int $size): array
{
    return [
        strlen(substr($text, $value)),
        strlen(substr($text, $value, $size)),
        strlen(strtolower($text)), strlen(strtoupper($text)),
        strlen(trim($text)), strlen(ltrim($text)), strlen(rtrim($text)),
    ];
}

function fixedLengths(string $text, int $offset, int $length): array
{
    return [
        strlen(substr($text, $offset)), strlen(substr($text, $offset, $length)),
        strlen(strtolower($text)), strlen(strtoupper($text)),
    ];
}

final class LengthReader
{
    public int $reads = 0;

    public function __get(string $name): mixed
    {
        ++$this->reads;
        return "Ab\0cd";
    }
}

function fields(mixed $obj, mixed $row): void
{
    echo strlen(substr($obj->text, -4, -1)), ' ', strlen(strtoupper($row['text'])), "\n";
}

function errors(mixed $value): void
{
    try { echo strlen(substr($value, 1)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
    try { echo strlen(strtolower($value)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
    try { echo strlen(trim($value)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
}

function main(): void
{
    $text = "\0 \fAz\xc3\xa9\t\n";
    echo json_encode(lengths($text, -5, -2)), "\n";
    echo json_encode(lengths('', 5, 0)), "\n";
    echo json_encode(lengths($text, PHP_INT_MIN, PHP_INT_MAX)), "\n";
    echo json_encode(fixedLengths($text, 1, PHP_INT_MIN)), "\n";
    echo json_encode(fixedLengths($text, PHP_INT_MAX, -1)), "\n";
    $reader = new LengthReader();
    fields($reader, ['text' => $text]);
    echo $reader->reads, "\n";
    errors([]);
}
?>
--EXPECT--
[5,3,9,9,5,7,7]
[0,0,0,0,0,0,0]
[9,9,9,9,5,7,7]
[8,0,9,9]
[0,0,9,9]
3 9
1
substr(): Argument #1 ($string) must be of type string, array given
strtolower(): Argument #1 ($string) must be of type string, array given
trim(): Argument #1 ($string) must be of type string, array given
