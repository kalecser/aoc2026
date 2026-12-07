<?php

declare(strict_types=1);

echo 'Part 1 sample expected: 16 actual: ' . compute(sample()) . PHP_EOL;
echo 'Part 1 actual: ' . compute(input()) . PHP_EOL;
echo 'Part 2 sample expected: 16 actual: ' . compute(samplePartTwo(), true) . PHP_EOL;
echo 'Part 2 actual: ' . compute(input(), true) . PHP_EOL;

function compute(string $input, bool $singleBarcode = false): int
{
    $total = 0;
    $counts = [];
    $barcodes = explode("\n", str_replace("\r", '', trim($input)));

    if ($singleBarcode) {
        $barcodes = [implode('', $barcodes)];
    }

    foreach ($barcodes as $barcode) {
        $total += $counts[$barcode] ??= countInstructions($barcode);
    }

    return $total;
}

function countInstructions(string $barcode): int
{
    $length = strlen($barcode);
    $knownColors = array_filter(str_split($barcode), fn($color) => $color !== '?');

    for ($period = 1; $period <= $length; $period++) {
        $instructions = [];

        foreach ($knownColors as $index => $color) {
            $slot = $index % $period;

            // Positions sharing an instruction must agree on its color.
            if (isset($instructions[$slot]) && $instructions[$slot] !== $color) {
                continue 2;
            }

            $instructions[$slot] = $color;
        }

        return $period;
    }

    return 0;
}

function sample(): string
{
    return file_get_contents(__DIR__ . '/day04-0sample.txt');
}

function samplePartTwo(): string
{
    return file_get_contents(__DIR__ . '/day04-1sample.txt');
}

function input(): string
{
    return file_get_contents(__DIR__ . '/day04-input.txt');
}
