
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
</head>
<body>
<h2>Калькулятор</h2>
<form action="result.php" method="GET">
    <label>
        <input type="text" name="x1" required>
    </label>
    <label>
        <select name="operation" required>
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">×</option>
            <option value="/">÷</option>
        </select>
    </label>
    <label>
        <input type="text" name="x2" required>
    </label>
    <input type="submit" value="Посчитать">
</form>
</body>
</html>