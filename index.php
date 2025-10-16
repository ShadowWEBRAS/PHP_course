<?php

$speed_cars = [
    95,
    140,
    78
];

$summ_speed = 0;
$cars_count = 0;

foreach ($speed_cars as $speed) {
    $summ_speed += $speed;
    $cars_count++;
}

$sred_speed = $summ_speed / $cars_count;

echo 'Средняя скорость: ' . $sred_speed;