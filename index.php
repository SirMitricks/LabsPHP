<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="style.css">
    <title>Labs.php</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jura:wght@300..700&display=swap" rel="stylesheet">
</head>
<body>
<main>
    <h1>Лабораторные работы</h1>
    <details id="details1">
        <summary class="mainSummary">Lab1</summary>
        <details id="details1.1">
            <summary>1.2. Программирование линейных алгоритмов | Вариант:6 | Высокий уровень</summary>
            <?php
            // Определяем переменные до их использования в форме
            $L = isset($_POST['L']) ? floatval($_POST['L']) : 0.04;
            $U = isset($_POST['U']) ? floatval($_POST['U']) : 100;
            $C = 1e-6;

            // Расчет амплитуды силы тока
            $I = $U * sqrt($C / $L);
            ?>

            <form method="post">
                <label>Индуктивность L (Гн):</label>
                <input type="number" step="0.01" name="L" value="<?= $L ?>" required>
                <label>Амплитуда напряжения U (В):</label>
                <input type="number" step="1" name="U" value="<?= $U ?>" required>
                <button type="submit">Рассчитать</button>
            </form>

            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                <h3>Результат:</h3>
                <p>L = <?= $L ?> Гн</p>
                <p>U = <?= $U ?> В</p>
                <p>C = <?= $C ?> Ф</p>
                <p><strong>Амплитуда силы тока: <?= number_format($I, 4) ?> А</strong></p>
            <?php endif; ?>
        </details>
        <details id="details1.2">
            <summary>2.2. Условные операторы | Вариант:24 | Высокий уровень</summary>
            <?php
            // Получаем значения из формы
            if (isset($_POST['r1'])) $r1 = floatval($_POST['r1']); else $r1 = 0.01;
            if (isset($_POST['r2'])) $r2 = floatval($_POST['r2']); else $r2 = 0.02;
            if (isset($_POST['r3'])) $r3 = floatval($_POST['r3']); else $r3 = 0.03;
            if (isset($_POST['E'])) $E = floatval($_POST['E']); else $E = 3.0;

            // Расчет потенциалов
            $phi1 = $E * $r1;
            $phi2 = $E * $r2;
            $phi3 = $E * $r3;
            $phi_max = max($phi1, $phi2, $phi3);
            ?>
            <form method="post">
                r1: <input type="number" step="0.01" name="r1" value="<?= $r1 ?>"><br>
                r2: <input type="number" step="0.01" name="r2" value="<?= $r2 ?>"><br>
                r3: <input type="number" step="0.01" name="r3" value="<?= $r3 ?>"><br>
                E: <input type="number" step="0.1" name="E" value="<?= $E ?>"><br>
                <button>Рассчитать</button>
            </form>
            <?php if (isset($_POST['r1'])): ?>
                <p>Потенциалы: <?= number_format($phi1, 3) ?>, <?= number_format($phi2, 3) ?>, <?= number_format($phi3, 3) ?> МВ</p>
                <p>Максимальный: <?= number_format($phi_max, 3) ?> МВ</p>
            <?php endif; ?>
        </details>
        <details id="details1.3">
            <summary>3.2. Операторы цикла с предусловием и постусловием | Вариант:12 | Высокий уровень</summary>
            <?php
            // Получаем числа из формы
            $numbers = [];
            if (isset($_POST['numbers'])) {
                $input = $_POST['numbers'];
                // Разделяем введенные числа по запятым
                $numbers = array_map('floatval', explode(',', $input));
            }
            ?>
            <form method="post">
                Введите числа через запятую:
                <input type="text" name="numbers" value="<?= isset($_POST['numbers']) ? $_POST['numbers'] : '' ?>" size="30">
                <button>Найти числа</button>
            </form>
            <?php
            if (!empty($numbers)) {
                echo "<h3>Результат:</h3>";
                echo "Введенные числа: " . implode(', ', $numbers) . "<br>";

                // Находим числа в интервале от -3 до 5
                $found = [];
                foreach ($numbers as $num) {
                    if ($num >= -5 && $num <= 5) {
                        $found[] = $num;
                    }
                }

                if (!empty($found)) {
                    echo "Числа в интервале [-5, 5]: " . implode(', ', $found);
                } else {
                    echo "В интервале [-5, 5] чисел не найдено";
                }
            }
            ?>
        </details>
    </details>
    <details id="details2">
        <summary class="mainSummary">Lab2</summary>
        <details id="details2.1">
            <summary>4.1. Одномерные массивы | Вариант:1 | Высокий уровень</summary>
            <form method="post">
                Введите двоичное число: <input type="text" name="binary" required>
                <input  type="submit" value="Перевести">
            </form>
            <?php
            if ($_POST) {
                $binary = $_POST['binary'];
                if (preg_match('/^[01]+$/', $binary)) {
                    $hex = base_convert($binary, 2, 10);
                    echo "Результат: " . strtoupper($hex) . "<br><br>";
                } else {
                    echo "Ошибка: введите только 0 и 1<br><br>";
                }
            }
            ?>
        </details>
        <details id="details2.2">
            <summary>4.2. Двумерные массивы | Вариант:1 | Высокий уровень</summary>
            <form method="post">
                Точки (x1,y1;x2,y2):<br>
                <input type="text" name="points" value="1,2;3,4;5,6">
                <input type="submit" value="Найти">
            </form>
            <?php
            if ($_POST) {
                $points = $_POST['points'];

                // Разбиваем строку на точки
                $points_arr = explode(';', $points);
                $coords = [];

                // Обрабатываем каждую точку
                foreach ($points_arr as $point) {
                    $xy = explode(',', $point);
                    if (count($xy) == 2) {
                        $coords[] = [floatval($xy[0]), floatval($xy[1])];
                    }
                }

                // Простой алгоритм: берем первую и вторую точку для окружности
                if (count($coords) >= 2) {
                    $x1 = $coords[0][0];
                    $y1 = $coords[0][1];
                    $x2 = $coords[1][0];
                    $y2 = $coords[1][1];

                    // Центр - середина между двумя точками
                    $center_x = ($x1 + $x2) / 2;
                    $center_y = ($y1 + $y2) / 2;

                    // Радиус - половина расстояния между точками
                    $radius = sqrt(pow($x2 - $x1, 2) + pow($y2 - $y1, 2)) / 2;

                    echo "Центр: ($center_x, $center_y)<br>";
                    echo "Радиус: $radius<br>";
                } else {
                    echo "Нужно минимум 2 точки<br>";
                }
            }
//            проверка git 2.1
            ?>
        </details>
    </details>
</main>
<script src="script.js"></script>
</body>
</html>



