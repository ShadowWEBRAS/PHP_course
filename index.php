<?php
// Функция № 1
function If_be($array, $value) {
    $exists = false;

    foreach ($array as $element) {
        if ($exists) {
            break;
        }

        if ($element !== $value) {
            continue;
        }

        $exists = true;
    }

    return $exists;
}

// Пример
$testArray = [1, 2, 3, 4, 5];
echo If_be($testArray, 6) ? 'true' : 'false'; // false

echo "<br>";

// Функция № 2
function digit_in_array($array, $value) {
    $count = 0;

    foreach ($array as $element) {
        if ($element !== $value) {
            continue;
        }

        $count++;

    }

    return $count;
}

// Пример
$testArray = [1, 2, 1, 3, 1, 4];
echo digit_in_array($testArray, 1); // 3

echo "<br>";

/*Задача № 1
$line = trim(fgets(STDIN));
$nums = explode(' ', $line);
foreach($nums as $num) {
    if ($num % 2 === 0) {
        echo $num . ' ';
    }
}
Задача № 2

$n = (int)trim(fgets(STDIN));

if ($n === 0) {
    return;
}

if ($n === 1) {
    echo 0;
    return;
}

$fib = [0, 1];
for($i=1; $i < $n-1; $i++) {
    $fib[] = $fib[$i] + $fib[$i-1];
}

echo implode(' ', $fib);*/
