<?php

#[Native]
class StorageRow
{
    public uint8 $key;
    public int16 $value;
    public float32 $ratio;
}

function fixed_storage(std::array<uint16, [2, 3]> $grid, int $number): void
{
    $row = new StorageRow();
    $map = std::map<uint8, int16>();
    $map[$row->key] = $row->value;
    $map[$number] = $number;
    $samples = std::vector<float32>();
    $samples[] = $row->ratio;
    $ordered = std::orderedMap<int32, uint64>();
    $ordered[$number] = $row->key;
    $grid[0][1] = $map[$row->key];
}
