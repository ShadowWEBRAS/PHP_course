<?php
// Задание № 1
echo strtoupper(fgets(STDIN));
// Задание № 2
$line = trim(fgets(STDIN));
$words = explode(' ', $line);
while ($words !== []) {
    echo array_pop($words);
    echo ' ';
}