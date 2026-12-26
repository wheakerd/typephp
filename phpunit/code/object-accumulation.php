<?php
declare(strict_types=1);

function accumulateLines(array $rows): int
{
    $sum = 0;
    foreach ($rows as $row) {
        $sum += $row->qty * $row->price;
        $sum += $row->price - $row->qty;
        $sum += $row->qty + $row->price;
        $sum += $row->qty * 2;
        $sum += $row->discount ?? $row->price;
        $sum += $row->active ? $row->qty : 0;
        $sum += $row->meta['id'];
    }
    return $sum;
}

function lineTotals(array $rows): array
{
    $sum = 0;
    $totals = [];
    foreach ($rows as $row) {
        $totals[] = ($sum += $row->qty * $row->price);
    }
    return $totals;
}

function otherLines(array $rows, string $key): int
{
    $sum = 0;
    foreach ($rows as $row) {
        $sum += $row->$key * $row->price;
        $sum += $row->meta->qty * $row->price;
    }
    return $sum;
}
