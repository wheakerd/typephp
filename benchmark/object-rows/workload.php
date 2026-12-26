<?php
declare(strict_types=1);

final class Category
{
    public function __construct(public int $id) {}
}

final class CartLine
{
    public int $qty;
    public int $price;
    public ?int $discount;
    public bool $active;
    public string $name;
    public string $kind;
    public array $meta;
    public ?Category $category;

    public function __construct(int $id)
    {
        $this->qty = $id % 13;
        $this->price = $id % 7 + 1;
        $this->discount = $id % 3 ? null : $id % 5;
        $this->active = $id % 3 !== 0;
        $this->name = 'item' . $id;
        $this->kind = $id % 2 ? 'red' : 'blue';
        $this->meta = ['id' => $id];
        $this->category = $id % 4 ? new Category($id) : null;
    }

    public function quantity(): int { return $this->qty; }
    public function amount(): int { return $this->qty * $this->price; }
    public function scaled(int $factor): int { return $this->qty * $factor; }
}

function measureObjects(string $case, int $n): int
{
    $rows = [];
    for ($i = 0; $i < 64; ++$i) {
        $rows[] = new CartLine($i);
    }
    $sum = 0;
    if ($case === 'read') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->qty;
            }
        }
    } elseif ($case === 'pair') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->qty + $row->price;
            }
        }
    } elseif ($case === 'price') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->qty * $row->price;
            }
        }
    } elseif ($case === 'delta') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->price - $row->qty;
            }
        }
    } elseif ($case === 'score') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->qty * 2;
            }
        }
    } elseif ($case === 'getter') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->quantity();
            }
        }
    } elseif ($case === 'method') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->amount();
            }
        }
    } elseif ($case === 'arg') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->scaled(2);
            }
        }
    } elseif ($case === 'safe') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row?->qty ?? 0;
            }
        }
    } elseif ($case === 'isset') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)isset($row->discount);
            }
        }
    } elseif ($case === 'empty') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)empty($row->discount);
            }
        }
    } elseif ($case === 'coalesce') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->discount ?? 0;
            }
        }
    } elseif ($case === 'fallback') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->discount ?? $row->price;
            }
        }
    } elseif ($case === 'optional') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->category?->id ?? 0;
            }
        }
    } elseif ($case === 'nested') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->category->id ?? 0;
            }
        }
    } elseif ($case === 'condition') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->active ? $row->qty : 0;
            }
        }
    } elseif ($case === 'equal') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)($row->kind === 'red');
            }
        }
    } elseif ($case === 'limit') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)($row->qty > 5);
            }
        }
    } elseif ($case === 'null') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)($row->discount !== null);
            }
        }
    } elseif ($case === 'length') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += strlen($row->name);
            }
        }
    } elseif ($case === 'starts') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)str_starts_with($row->name, 'item1');
            }
        }
    } elseif ($case === 'array') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->meta['id'];
            }
        }
    } elseif ($case === 'index') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += $row->meta['id'] ?? 0;
            }
        }
    } elseif ($case === 'type') {
        for ($i = 0; $i < $n; ++$i) {
            foreach ($rows as $row) {
                $sum += (int)($row instanceof CartLine);
            }
        }
    }
    return $sum;
}

function main(int $argc, array $argv): void
{
    $n = (int)$argv[1];
    $cases = [
        'read', 'pair', 'price', 'delta', 'score', 'getter', 'method', 'arg',
        'safe', 'isset', 'empty', 'coalesce', 'fallback', 'optional', 'nested', 'condition',
        'equal', 'limit', 'null', 'length', 'starts', 'array', 'index', 'type',
    ];
    foreach ($cases as $case) {
        measureObjects($case, 500);
        $start = hrtime(true);
        $checksum = measureObjects($case, $n);
        $elapsed = hrtime(true) - $start;
        echo $case, ' ', $checksum, ' ', $elapsed, "\n";
    }
}
