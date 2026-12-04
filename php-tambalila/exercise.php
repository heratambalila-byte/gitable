<?php

function add($a, $b) { return $a + $b; }
function sub($a, $b) { return $a - $b; }
function mul($a, $b) { return $a * $b; }
function div($a, $b) { return $a / $b; }

function isPrime($n) {
    if ($n < 2 || floor($n) != $n)
        return false;

    for ($i = 2; $i <= sqrt($n); $i++)
        if ($n % $i == 0) return false;

    return true;
}

function isEven($n) {
    return $n == 0 ? "Zero" :
        (floor($n) != $n ? "Neither" :
        ($n % 2 == 0 ? "Even" : "Odd"));
}

function result($n) {
    return $n . " - " . isEven($n) . " - " .
        (isPrime($n) ? "Prime" : "Not Prime");
}

$a = (int) ($argv[1] ?? 0);
$b = (int) ($argv[2] ?? 0);

if ($a < 100 || $b < 100)
    exit("Minimum 3 digits.");

echo "Addition: " . result(add($a, $b)) . PHP_EOL;
echo "Subtraction: " . result(sub($a, $b)) . PHP_EOL;
echo "Multiplication: " . result(mul($a, $b)) . PHP_EOL;
echo "Division: " . result(div($a, $b)) . PHP_EOL;

echo "Rachel Heart Tambalila" . PHP_EOL;

?>