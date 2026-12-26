--TEST--
Fixed-width fields and Std elements compute in the expression type and narrow once on write
--FILE--
<?php
#[Native]
class Numbers {
    public uint64 $wide;
    public static uint64 $shared;
    public uint32 $small = 7;
    public static uint16 $result = 7;
    public int8 $signed = -7;
    public int $calls = 0;
    public function divisor(): int {
        $this->calls++;
        return -3;
    }
}

function main(): void {
    $n = new Numbers();
    $n->wide = 7;
    Numbers::$shared = 7;
    $v = std::vector<uint64>([7]);
    var_dump($n->wide % -3, Numbers::$shared % -3);
    $n->wide %= $n->divisor();
    Numbers::$shared %= -3;
    $v[0] %= -3;
    var_dump($n->wide, Numbers::$shared, $v[0], $n->calls);
    $n->small %= -3;
    Numbers::$result %= -3;
    $n->signed %= 3;
    var_dump($n->small, Numbers::$result, $n->signed);

    $n->wide = -2;
    Numbers::$shared = -2;
    $v[0] = -2;
    var_dump($n->wide >> 1, Numbers::$shared >> 1);
    $n->wide >>= 1;
    Numbers::$shared >>= 1;
    $v[0] >>= 1;
    var_dump($n->wide, Numbers::$shared, $v[0]);

    $n->wide = 12;
    Numbers::$shared = 12;
    $n->wide /= -3;
    Numbers::$shared /= -3;
    var_dump($n->wide, Numbers::$shared);
}
?>
--EXPECT--
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
int(1)
int(-1)
int(-1)
int(-1)
int(-1)
int(-1)
int(-1)
int(-4)
int(-4)
