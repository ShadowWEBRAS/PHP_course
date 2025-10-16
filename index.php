<?php

// Задача 1
$array1 = [1, 3, 2];
sort($array1); // Сортируем массив от меньшего к большему
$result1 = implode(':', $array1); // Преобразуем в строку с разделителем ":"
echo $result1;

echo "<br>";

// Задача 2
$array2 = [1, 2, 3, 4, 5];
$result2 = array_slice($array2, 1, 3);
print_r($result2);

// Задача 3

/*$line = trim(fgets(STDIN));
$nums = explode(' ', $line);

$numsPrinted = [];
foreach ($nums as $num) {
    if (!isset($numsPrinted[$num])) {
        $numsPrinted[$num] = true;
        echo $num . ' ';
    }
}*/