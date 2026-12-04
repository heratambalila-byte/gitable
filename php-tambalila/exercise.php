<?php

declare(strict_types=1);

function add(int $first, int $second): int
{
    return $first + $second;
}

function subtract(int $first, int $second): int
{
    return $first - $second;
}

function multiply(int $first, int $second): int|float
{
    return $first * $second;
}

function divide(int $first, int $second): int|float
{
    return $first / $second;
}

function parity(int|float $number): string
{
    return match (true) {
        !is_int($number) => 'Neither',
        $number === 0 => 'Zero',
        $number % 2 === 0 => 'Even',
        default => 'Odd',
    };
}

function isPrime(int|float $number): bool
{
    if (!is_int($number) || $number < 2) {
        return false;
    }

    for ($factor = 2; $factor <= intdiv($number, $factor); $factor++) {
        if ($number % $factor === 0) {
            return false;
        }
    }

    return true;
}

function readInteger(string $label): int
{
    while (true) {
        echo $label . ' integer (at least three digits): ';
        $line = fgets(STDIN);

        if ($line === false) {
            fwrite(STDERR, PHP_EOL . 'Two integers are required.' . PHP_EOL);
            exit(1);
        }

        $number = filter_var(trim($line), FILTER_VALIDATE_INT);

        if ($number !== false && abs($number) >= 100) {
            return $number;
        }

        echo 'Enter a whole number with a magnitude of at least 100.' . PHP_EOL;
    }
}

$first = readInteger('First');
$second = readInteger('Second');
$product = multiply($first, $second);

if (!is_int($product) || $product === PHP_INT_MIN) {
    fwrite(STDERR, PHP_EOL . 'The product is too large for PHP integer arithmetic. Use smaller values.' . PHP_EOL);
    exit(1);
}

echo PHP_EOL;
foreach ([
    'Addition' => add($first, $second),
    'Subtraction' => subtract($first, $second),
    'Multiplication' => $product,
    'Division' => divide($first, $second),
] as $operation => $result) {
    $primeStatus = isPrime($result) ? 'Prime' : 'Not Prime';
    printf("%s: %s - %s - %s\n", $operation, $result, parity($result), $primeStatus);
}
