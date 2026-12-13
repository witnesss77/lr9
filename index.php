<?php
$student = 'Севрюков Ярослав';
$group = '251-361';
$start_value = 0;
$encounting = 25;
$step = 1;
$min_value = -10000;
$max_value = 10000;
$type = 'D';
$cycle = 'for';

function readNumber($name, $default, $min, $max, $precision = 1) {
    $value = $_GET[$name] ?? $default;
    if (!is_numeric($value)) return $default;
    return round(max($min, min($max, (float)$value)), $precision);
}

$start_value = readNumber('start', $start_value, -100, 100);
$encounting = (int)readNumber('count', $encounting, 1, 1000, 0);
$step = readNumber('step', $step, 0.1, 10);
$min_value = readNumber('min', $min_value, -10000, 10000, 0);
$max_value = readNumber('max', $max_value, -10000, 10000, 0);

$types = ['A' => 'Текст', 'B' => 'Маркированный список', 'C' => 'Нумерованный список', 'D' => 'Таблица', 'E' => 'Блоки'];
$cycles = ['for' => 'for — со счётчиком', 'while' => 'while — с предусловием', 'do' => 'do while — с постусловием'];
if (in_array($_GET['type'] ?? '', array_keys($types), true)) $type = $_GET['type'];
if (in_array($_GET['cycle'] ?? '', array_keys($cycles), true)) $cycle = $_GET['cycle'];

function calculate($x) {
    if ($x <= 10) {
        return 3 * $x + 9;
    } elseif ($x < 20) {
        $denominator = $x * $x - 121;
        if ($denominator == 0) return 'error';
        return ($x + 3) / $denominator;
    } else {
        return 4 * $x * $x;
    }
}

function formatNumber($number) {
    if ($number === 'error') return 'error';
    return (string)round($number, 3);
}

function formatRow($x, $f) {
    return 'f(' . formatNumber($x) . ') = ' . formatNumber($f);
}

function addRow($i, $start, $step, $min, $max, &$rows, &$values) {
    $x = round($start + $i * $step, 1);
    $f = calculate($x);
    $rows[] = ['x' => $x, 'f' => $f];
    if ($f === 'error') return true;
    $values[] = $f;
    return $f >= $min && $f < $max;
}

function renderResults($rows, $type) {
    switch ($type) {
        case 'A':
            foreach ($rows as $i => $row) {
                if ($i > 0) echo '<br>';
                echo formatRow($row['x'], $row['f']);
            }
            break;
        case 'B':
        case 'C':
            $tag = $type === 'B' ? 'ul' : 'ol';
            echo '<' . $tag . '>';
            foreach ($rows as $row) echo '<li>' . formatRow($row['x'], $row['f']) . '</li>';
            echo '</' . $tag . '>';
            break;
        case 'D':
            echo '<table><thead><tr><th>№</th><th>x</th><th>f(x)</th></tr></thead><tbody>';
            foreach ($rows as $i => $row) {
                echo '<tr><td>' . ($i + 1) . '</td><td>' . formatNumber($row['x']) . '</td><td>' . formatNumber($row['f']) . '</td></tr>';
            }
            echo '</tbody></table>';
            break;
        case 'E':
        echo '<div class="blocks">';

        foreach ($rows as $row) {
        echo '<div class="result-block">' .
            formatRow($row['x'], $row['f']) .
            '</div>';
        }

        echo '</div>';
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная работа № 9 — <?= $student ?>, <?= $group ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <img class="logo" src="logo.png" alt="Московский Политех">
    <div><h1>Лабораторная работа № 9</h1><p><?= $student ?> · <?= $group ?></p></div>
</header>
<main>
    <h2>Табулирование функции</h2>
    <h3 class="section-heading">Кусочная функция</h3>
    <div class="formula" aria-label="Кусочная функция">
        <span>f(x) =</span><span class="brace" aria-hidden="true">{</span>
        <div class="cases">
            <span>3x + 9,</span><span>x ≤ 10</span>
            <span class="fraction"><span>x + 3</span><span>x<sup>2</sup> − 121</span></span><span>10 &lt; x &lt; 20</span>
            <span>4x<sup>2</sup>,</span><span>x ≥ 20</span>
        </div>
    </div>
    <form method="get" action="index.php">
        <h3 class="section-heading">Параметры вычислений</h3>
        <p class="hint">Передвигайте ползунки, затем нажмите «Вычислить».</p>
        <div class="settings">
            <?php
            $sliders = [
                ['start', 'Начальное значение x', -100, 100, 0.1, $start_value],
                ['count', 'Количество вычислений', 1, 1000, 1, $encounting],
                ['step', 'Шаг', 0.1, 10, 0.1, $step],
                ['min', 'Минимальное значение', -10000, 10000, 1, $min_value],
                ['max', 'Максимальное значение', -10000, 10000, 1, $max_value]
            ];
            foreach ($sliders as [$name, $label, $min, $max, $increment, $value]): ?>
                <div class="setting">
                    <label for="<?= $name ?>"><?= $label ?>: <output id="<?= $name ?>-value" for="<?= $name ?>"><?= $value ?></output></label>
                    <input type="range" id="<?= $name ?>" name="<?= $name ?>" min="<?= $min ?>" max="<?= $max ?>" step="<?= $increment ?>" value="<?= $value ?>">
                </div>
            <?php endforeach; ?>
            <div class="setting"><label for="type">Тип вёрстки</label><select name="type" id="type">
                <?php foreach ($types as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $type === $key ? 'selected' : '' ?>><?= $key ?> — <?= $label ?></option>
                <?php endforeach; ?>
            </select></div>
            <div class="setting"><label for="cycle">Тип цикла</label><select name="cycle" id="cycle">
                <?php foreach ($cycles as $key => $label): ?>
                    <option value="<?= $key ?>" <?= $cycle === $key ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select></div>
        </div>
        <button type="submit">Вычислить</button>
        <a class="reset" href="index.php">Сбросить</a>
    </form>
    <h2>Результаты вычислений</h2>
    <?php
    $rows = [];
    $values = [];
    if ($min_value >= $max_value) {
        echo '<p>Минимальное значение должно быть меньше максимального.</p>';
    } else {
        switch ($cycle) {
            case 'for':
                for ($i = 0; $i < $encounting; $i++) {
                    if (!addRow($i, $start_value, $step, $min_value, $max_value, $rows, $values)) break;
                }
                break;
            case 'while':
                $i = 0;
                while ($i < $encounting) {
                    if (!addRow($i, $start_value, $step, $min_value, $max_value, $rows, $values)) break;
                    $i++;
                }
                break;
            case 'do':
                $i = 0;
                do {
                    if (!addRow($i, $start_value, $step, $min_value, $max_value, $rows, $values)) break;
                    $i++;
                } while ($i < $encounting);
                break;
        }
        renderResults($rows, $type);
        echo '<p>Выполнено вычислений: ' . count($rows) . '</p>';
        if (count($values) > 0) {
            $sum = array_sum($values);
            echo '<h2>Статистика</h2><ul>';
            echo '<li>Максимум: ' . formatNumber(max($values)) . '</li>';
            echo '<li>Минимум: ' . formatNumber(min($values)) . '</li>';
            echo '<li>Среднее: ' . formatNumber($sum / count($values)) . '</li>';
            echo '<li>Сумма: ' . formatNumber($sum) . '</li></ul>';
        } else {
            echo '<p>Нет числовых значений для статистики.</p>';
        }
    }
    ?>
</main>
<footer>Тип вёрстки: <?= $type ?> — <?= $types[$type] ?></footer>
<script>
    document.querySelectorAll('input[type="range"]').forEach(function (slider) {
        slider.addEventListener('input', function () {
            document.getElementById(slider.id + '-value').value = slider.value;
        });
    });
</script>
</body>
</html>
