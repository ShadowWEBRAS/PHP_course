<?php

/*Задание № 1
$line1 = trim(fgets(STDIN));
$line2 = trim(fgets(STDIN));

if (strlen($line1) !== strlen($line2)) {
    echo 'no';
    return;
}

$lineSymbols1 = [];
$lineSymbols2 = [];

$lenght = strlen($line1);
for ($i = 0; $i < $lenght; $i++) {
    if (isset($lineSymbols1[$line1[$i]])) {
        $lineSymbols1[$line1[$i]]++;
    } else {
        $lineSymbols1[$line1[$i]] = 1;
    }

    if (isset($lineSymbols2[$line2[$i]])) {
        $lineSymbols2[$line2[$i]]++;
    } else {
        $lineSymbols2[$line2[$i]] = 1;
    }
}

foreach ($lineSymbols1 as $symbol => $count) {
    if (!isset($lineSymbols2[$symbol]) || $lineSymbols2[$symbol] !== $count) {
        echo 'no';
        return;
    }
}

echo 'yes';

Задание № 2

$line = trim(fgets(STDIN));
$nums = explode(' ', $line);

$max = $nums[0] * $nums[1];
foreach($nums as $i => $num1) {
    foreach($nums as $j => $num2) {
        if ($i === $j) {
            continue;
        }
        $product = $num1 * $num2;
        if ($product > $max) {
            $max = $product;
        }
    }
}
echo $max;*/