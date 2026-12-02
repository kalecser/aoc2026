<?php

declare(strict_types=1);

// Rows are the current color; columns are the next requested color.
// Equal colors require a full cycle: the robot must move forward.
// Each row is ordered from furthest to nearest.
const DISTANCES = [
    'r' => ['r' => 6, 'v' => 5, 'b' => 4, 'g' => 3, 'y' => 2, 'o' => 1],
    'o' => ['o' => 6, 'r' => 5, 'v' => 4, 'b' => 3, 'g' => 2, 'y' => 1],
    'y' => ['y' => 6, 'o' => 5, 'r' => 4, 'v' => 3, 'b' => 2, 'g' => 1],
    'g' => ['g' => 6, 'y' => 5, 'o' => 4, 'r' => 3, 'v' => 2, 'b' => 1],
    'b' => ['b' => 6, 'g' => 5, 'y' => 4, 'o' => 3, 'r' => 2, 'v' => 1],
    'v' => ['v' => 6, 'b' => 5, 'g' => 4, 'y' => 3, 'o' => 2, 'r' => 1],
];

echo 'Part 1 sample expected: 16 actual: ' . compute(sample()) . PHP_EOL;
echo 'Part 1 actual: ' . compute(input()) . PHP_EOL;
echo 'Part 2 sample expected: 32 actual: ' . compute(rearrange('rybryb')) . PHP_EOL;
echo 'Part 2 actual: ' . compute(rearrange(input())) . PHP_EOL;

function rearrange(string $input): string
{
    $program = trim($input);
    $counts_per_waypoint = [
        'r' => 0,
        'o' => 0,
        'y' => 0,
        'g' => 0,
        'b' => 0,
        'v' => 0,
    ];

    foreach (str_split($program) as $color) {
        $counts_per_waypoint[$color]++;
    }

    $rearranged = '';

    foreach (str_split('rvbgyo') as $color) {
        $rearranged .= str_repeat($color, $counts_per_waypoint[$color]);
    }

    return $rearranged;
}

function compute(string $input): int
{
    $program = trim($input);
    $current = 'r';
    $distance = 0;

    for ($i = 0, $length = strlen($program); $i < $length; $i++) {
        $next = $program[$i];
        $distance += DISTANCES[$current][$next];
        $current = $next;
    }

    return $distance;
}

function sample(): string
{
    return file_get_contents(__DIR__ . '/day02-0sample.txt');
}

function input(): string
{
    return file_get_contents(__DIR__ . '/day02-input.txt');
}
