<?php

declare(strict_types=1);

echo 'Part 1 sample expected: 30 actual: ' . compute(sample()) . PHP_EOL;
echo 'Part 1 actual: ' . compute(input()) . PHP_EOL;
echo 'Part 2 sample expected: 196 actual: ' . compute(samplePartTwo(), true) . PHP_EOL;
echo 'Part 2 actual: ' . compute(input(), true) . PHP_EOL;

function compute(string $input, bool $includeRotated = false): int
{
    $matrix = array_map('str_split', explode("\n", str_replace("\r", '', trim($input))));
    $height = count($matrix);
    $width = count($matrix[0]);
    $squares = 0;

    foreach ($matrix as $row => $cells) {
        foreach ($cells as $column => $cell) {
            if ($cell !== '#') {
                continue;
            }

            // Start at the topmost corner (top-left for aligned squares).
            // One side is (dx, dy); its perpendicular is (-dy, dx).
            for ($dx = 1; $column + $dx < $width && $row + $dx < $height; $dx++) {
                $maxDy = $includeRotated ? min($column, $height - $row - $dx - 1) : 0;

                for ($dy = 0; $dy <= $maxDy; $dy++) {
                    if ($matrix[$row + $dy][$column + $dx] === '#'
                        && $matrix[$row + $dx][$column - $dy] === '#'
                        && $matrix[$row + $dy + $dx][$column + $dx - $dy] === '#') {
                        $squares++;
                    }
                }
            }
        }
    }

    return $squares;
}

function sample(): string
{
    return file_get_contents(__DIR__ . '/day03-0sample.txt');
}

function samplePartTwo(): string
{
    return file_get_contents(__DIR__ . '/day03-1sample.txt');
}

function input(): string
{
    return file_get_contents(__DIR__ . '/day03-input.txt');
}
