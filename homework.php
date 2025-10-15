<?php
$a = 1.1;
$b = 1.2;
$c = 1.3;
function sum($a, $b, $c) {
    $min = $a;
    if ($b < $min) {
        $min = $b;
    }
    if ($c < $min) {
        $min = $c;
    }
    return $min;
}
echo sum($a, $b, $c);
echo "<br>";
// задание 2

$num1 = 5;
$num2 = 2;
function ymnoshenie(&$num1, &$num2) {
    $num1 *= 2;
    $num2 *= 2;
}

echo ("$num1 and $num2");

// задание 3
echo "<br>";
$number = 5;
$flag = true;
function factorial($n) {
    if ($n < 0) return 0;
    if ($n == 0 || $n == 1) return 1;

    return $n * factorial($n - 1);
}

$number = 5;
echo factorial($number);
// задание 4
echo "<br>";

$nume = 10;
function printNumbers($n) {
    // Базовый случай: если число отрицательное, прекращаем рекурсию
    if ($n < 0) {
        return;
    }

    // Рекурсивный вызов для чисел от 0 до n-1
    printNumbers($n - 1);
    echo $n . "<br>";
}
printNumbers($nume);