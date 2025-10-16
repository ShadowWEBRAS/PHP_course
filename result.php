<?php
$result = require __DIR__ . '/calc.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат вычислений</title>
</head>
<body>
<h2>Результат вычислений:</h2>
<p><?= htmlspecialchars($result) ?></p>
<a href="index.php">Вернуться к калькулятору</a>
</body>
</html>