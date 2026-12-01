<?php

declare(strict_types=1);

echo "Part 1 sample expected: 186276 actual: " . compute(sample()) . PHP_EOL;
echo "Part 1 actual: " . compute(input()) . PHP_EOL;

echo "Part 2 sample expected: 193050 actual: " . compute(sample(), true) . PHP_EOL;
echo "Part 2 actual: " . compute(input(), true) . PHP_EOL;

function compute(string $input, bool $leastCommon = false): int
{
    $ids = array_map('intval', preg_split('/\s+/', trim($input), -1, PREG_SPLIT_NO_EMPTY));
    $frequencies = array_count_values($ids);
    if ($leastCommon) {
        asort($frequencies, SORT_NUMERIC);
    } else {
        arsort($frequencies, SORT_NUMERIC);
    }
    $ids = array_keys($frequencies);

    if (count($ids) < 3) {
        throw new InvalidArgumentException('At least three distinct IDs are required.');
    }

    return $ids[0] * $ids[1] * $ids[2];
}

function sample(): string
{
    return file_get_contents(__DIR__ . '/day01-0sample.txt');
}

function input(): string
{
    return file_get_contents(__DIR__ . '/day01-input.txt');
}
