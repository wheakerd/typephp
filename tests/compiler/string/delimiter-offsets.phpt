--TEST--
Delimiter offsets, strict prefix tests and single-byte offsets on mixed values
--FILE--
<?php
declare(strict_types=1);

final class CharacterBag implements ArrayAccess
{
    public function offsetGet(mixed $index): mixed { echo "read $index\n"; return 'A'; }
    public function offsetExists(mixed $index): bool { echo "isset $index\n"; return true; }
    public function offsetSet(mixed $index, mixed $value): void {}
    public function offsetUnset(mixed $index): void {}
}

function delimiters(mixed $s): void
{
    echo json_encode([
        strpos($s, '-') + 1,
        substr($s, strpos($s, '-') + 1),
        substr($s, strrpos($s, '-') + 1),
        strstr($s, '-') !== false,
        strrpos($s, '-') === false,
        strncmp($s, 'Ab', 2) === 0,
        0 !== strncasecmp($s, 'aB', 2),
    ]), "\n";
    try {
        echo json_encode([substr($s, 0, strpos($s, '-')), substr($s, 0, strrpos($s, '-'))]), "\n";
    } catch (TypeError $e) {
        echo "invalid length\n";
    }
}

function bytes(mixed $s, int $index): void
{
    var_dump(isset($s[$index]), $s[$index] === 'A');
}

function binaryOffsets(mixed $s): void
{
    var_dump("\xff" === $s[-1], $s[1] === "\0", isset($s[-3]), isset($s[-4]));
    var_dump(substr($s, 0, strpos($s, "\0")), strncmp($s, "A\0", 2) === 0);
}

function initials(array $items): void
{
    $out = [];
    foreach ($items as $item) {
        $out[] = $item[0];
    }
    echo json_encode($out), "\n";
}

function badArguments(mixed $s): void
{
    try { var_dump(substr($s, strrpos($s, '-') + 1)); } catch (TypeError $e) { echo "search error\n"; }
    try { var_dump(strncmp($s, 'A', 1) === 0); } catch (TypeError $e) { echo "prefix error\n"; }
    try { var_dump(strstr($s, '-') !== false); } catch (TypeError $e) { echo "match error\n"; }
}

function main(): void
{
    delimiters('Ab-1-2');
    delimiters('-ab-');
    delimiters('ab');
    binaryOffsets("A\0\xff");
    bytes('BA', -1);
    bytes(['AA'], 0);
    bytes(new CharacterBag(), 2);
    initials(['ABC', "\0", ['xyz'], new CharacterBag()]);
    badArguments([]);
    badArguments(42);
    set_error_handler(function (int $level, string $message, string $file, int $line): bool {
        throw new RuntimeException($message);
    });
    try { bytes('', 0); } catch (RuntimeException $e) { echo $e->getMessage(), "\n"; }
    try { initials(['']); } catch (RuntimeException $e) { echo $e->getMessage(), "\n"; }
    restore_error_handler();
}
?>
--EXPECT--
[3,"1-2","2",true,false,true,false]
["Ab","Ab-1"]
[1,"ab-","",true,false,false,true]
["","-ab"]
[1,"b","b",false,true,false,false]
invalid length
bool(true)
bool(true)
bool(true)
bool(false)
string(1) "A"
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
isset 2
read 2
bool(true)
bool(true)
read 0
["A","\u0000","xyz","A"]
search error
prefix error
match error
search error
prefix error
match error
Uninitialized string offset 0
Uninitialized string offset 0
