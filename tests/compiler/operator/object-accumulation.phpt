--TEST--
Object row accumulation preserves getter order, short-circuiting and nested offsets
--FILE--
<?php
declare(strict_types=1);

final class LineProbe implements ArrayAccess
{
    public string $trace = '';
    public mixed $qty = '3';

    public function __isset(string $key): bool
    {
        $this->trace .= "?$key ";
        return $key !== 'missing';
    }

    public function __get(string $key): mixed
    {
        $this->trace .= "$key ";
        if ($key === 'price') {
            $this->qty = 5;
            return '2';
        }
        if ($key === 'fail') {
            throw new RuntimeException('failed');
        }
        return match ($key) {
            'zero' => 0, 'discount' => null, 'active' => true,
            'inactive' => false, 'meta' => $this, 'invalid' => [],
            default => throw new RuntimeException('unexpected read'),
        };
    }

    public function offsetGet(mixed $key): mixed
    {
        $this->trace .= "[$key] ";
        return 7;
    }

    public function offsetExists(mixed $key): bool { throw new RuntimeException('unexpected isset'); }
    public function offsetSet(mixed $key, mixed $value): void {}
    public function offsetUnset(mixed $key): void {}
}

function amounts(array $rows): void
{
    $sum = 0;
    foreach ($rows as $row) {
        $sum += $row->qty * $row->price;
        $sum += $row->price - $row->qty;
        $sum += $row->qty + $row->price;
        $sum += $row->qty * 2;
        $sum += $row->discount ?? $row->price;
        $sum += $row->missing ?? $row->qty;
        $sum += $row->zero ?? $row->fail;
        $sum += $row->active ? $row->price : 0;
        $sum += $row->inactive ? $row->fail : 1;
        $sum += $row->meta['id'];
        $sum += $row->meta['1'];
        $sum += $row->meta[0];
        echo $sum, "\n";
    }
}

function errors(array $rows): void
{
    $sum = 9;
    foreach ($rows as $row) {
        try {
            $sum += $row->fail + $row->never;
        } catch (RuntimeException $e) {
            echo $e->getMessage(), "\n";
        }
        try {
            $sum += $row->invalid * $row->price;
        } catch (TypeError $e) {
            echo "type error\n";
        }
        echo $sum, "\n";
    }
}

function main(): void
{
    $probe = new LineProbe();
    $plain = (object)['qty' => 4, 'price' => 3, 'discount' => 1, 'zero' => 0,
        'active' => true, 'inactive' => false, 'meta' => ['id' => 9, 1 => 8, 0 => 7]];
    amounts([$plain, $probe, $plain]);
    errors([$probe]);
    echo $probe->trace, "end\n";
}
?>
--EXPECT--
59
110
169
failed
type error
9
price price price ?discount discount price ?missing ?zero zero active price inactive meta [id] meta [1] meta [0] fail invalid price end
