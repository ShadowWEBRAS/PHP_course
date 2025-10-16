<?php
$login = !empty($_GET['login']) ? $_GET['login'] : '';
$password = !empty($_GET['password']) ? $_GET['password'] : '';

if ($login === '') {
    $message = 'Логин не передан!';
} elseif ($login !== 'admin') {
    $message = 'Пользователь не найден!';
} elseif ($password !== 'Pa$$w0rd') {
    $message = 'Пароль неверный!';
} else {
    $message = 'Логин и пароль верные!';
}

echo $message;

// Задание № 2

/*$line1 = trim(fgets(STDIN));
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

echo 'yes';*/