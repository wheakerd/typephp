--TEST--
Native objects: nullable overrides, single evaluation and non-null field writes
--FILE--
<?php
#[Native]
class Entry {}

#[Native]
class Store {
    public Entry $item;
    public static Entry $shared;
    public ?Entry $optional;
    public int $calls = 0;

    public function accept(Entry $entry): bool { return true; }
    public function get(): ?Entry { return null; }

    public function missing(): ?Entry {
        $this->calls++;
        return null;
    }
}

#[Native]
class ChildStore extends Store {
    public function accept(?Entry $entry): bool { return $entry === null; }
    public function get(): Entry { return $this->item; }
}

#[Native]
function writeFields(Store $store, ?Entry $value): void {
    $store->optional = $value;
    try {
        $store->item = $value;
    } catch (Error $e) {
        echo "instance\n";
    }
    try {
        Store::$shared = $store->missing();
    } catch (Error $e) {
        echo "static\n";
    }
    $empty = std::array<Entry, 1>();
    try {
        $store->item = $empty[0];
    } catch (Error $e) {
        echo "element\n";
    }
}

function main(): void {
    $store = new ChildStore();
    $entry = new Entry();
    var_dump($store->item === null, Store::$shared === null);
    $store->item = $entry;
    Store::$shared = $entry;
    writeFields($store, null);
    var_dump($store->item === $entry, Store::$shared === $entry, $store->calls);
    var_dump($store->optional === null, $store->accept(null), $store->get() === $entry);
}
?>
--EXPECT--
bool(true)
bool(true)
instance
static
element
bool(true)
bool(true)
int(1)
bool(true)
bool(true)
bool(true)
