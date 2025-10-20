<form method="get" action="">
Имя: <input type="text" name="name"><br><br>
Группа: <input type="text" name="group"><br><br>
Пол:
<input type="radio" name="gender" value="Мужской"> Мужской
<input type="radio" name="gender" value="Женский"> Женский<br><br>
День:
<select name="day">
<option value="">--</option>
<?php for ($d=1;$d<=31;$d++) echo "<option value='$d'>$d</option>"; ?>
</select>
Месяц:
<select name="month">
<option value="">--</option>
<?php

$months=['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
foreach($months as $m) echo "<option value='$m'>$m</option>";

?>
</select>
Год:
<select name="year">
<option value="">--</option>

<?php for ($y=2021;$y>=1900;$y--) echo "<option value='$y'>$y</option>"; ?>

</select><br><br>
<input type="checkbox" name="license" value="Есть"> Наличие водительского удостоверения<br><br>
<input type="submit" value="Отправить">
</form>

<?php
if (!empty($_GET)) {
    $name = trim($_GET['name'] ?? '');
    $group = trim($_GET['group'] ?? '');
    $gender = $_GET['gender'] ?? '';
    $day = $_GET['day'] ?? '';
    $month = $_GET['month'] ?? '';
    $year = $_GET['year'] ?? '';
    $license = isset($_GET['license']) ? 'Есть' : 'Нет';
//Проверка что именно не заполнено
    $missing = [];
    if ($name === '') $missing[] = 'Имя';
    if ($group === '') $missing[] = 'Группа';
    if ($gender === '') $missing[] = 'Пол';
    if ($day === '') $missing[] = 'День рождения';
    if ($month === '') $missing[] = 'Месяц';
    if ($year === '') $missing[] = 'Год';
//Вывод всего того что не заполнено
    if ($missing) {
        echo "Не заполнены поля: " . implode(', ', $missing);
//Вывод пенсии
    } else {
        $age = date("Y") - (int)$year;
        $retirement = ($gender === 'Мужской') ? 65 : 63;
        $yearsLeft = max($retirement - $age, 0);
        echo "Лет до пенсии: $yearsLeft";
    }
}
?>
<a href="index.html">Обратно</a>