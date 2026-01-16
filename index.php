<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Объем конуса (вариант 17)</title>
</head>
<body>
    <h1>Вычисление объема конуса (проверка системы изменений)</h1>
    <form method="post">
        <label>Радиус основания (r):</label>
        <input type="number" step="any" name="radius" required><br><br>
        <label>Высота конуса (h):</label>
        <input type="number" step="any" name="height" required><br><br>
        <input type="submit" value="Рассчитать">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $r = $_POST['radius'];
        $h = $_POST['height'];
        
        if (is_numeric($r) && is_numeric($h)) {
            // Формула объема конуса: V = (1/3) * π * r^2 * h
            $volume = (1/3) * pi() * pow($r, 2) * $h;
            echo "<p><strong>Результат:</strong> Объем конуса с радиусом $r и высотой $h равен " . round($volume, 2) . " куб.ед.</p>";
        } else {
            echo "<p style='color:red;'>Ошибка: введите числа!</p>";
        }
    }
    ?>
</body>
</html>