<?php
// Выводим собственный исходный код
$data = file_get_contents(__DIR__ . '/index.php');
echo $data;

echo "<br>";

echo "Все файлы в директории";
$currentDir = __DIR__;
$allItems = scandir($currentDir);
foreach ($allItems as $item) {
    if ($item !== '.' && $item !== '..') {
        echo $item . "<br>";
    }
}

echo "<br>";

/*Задача
$line = trim(fgets(STDIN));
$nums = explode(' ', $line);

foreach ($nums as $i => $num1) {
    foreach ($nums as $j => $num2) {
        if ($i === $j) {
            continue;
        }

        echo $num1 . ' ' . $num2 . PHP_EOL;
    }
}*/
