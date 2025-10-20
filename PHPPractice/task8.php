<?php
//Вписать GET что бы получить echo а то без этого вся страница была в ошибках//
if (isset($_GET['name'])){
$name=$_GET['name'];
$age=$_GET['age'];
$floor=$_GET['floor'];
if (isset($name)){
echo "Здравствуйте ".$name.", Вы указали данные:".$age." , ".$floor;
}
}
if (isset($_GET['n1'])){
$number1 = $_GET['n1'];
$number2 = $_GET['n2'];
$number3 = $_GET['n3'];
$maxNumber = max($number1, $number2, $number3);
$minNumber = min($number1, $number2, $number3);
echo $maxNumber."<br>";
echo $minNumber."<br>";
}
if (isset($_GET['text'])) {
    $text = $_GET['text'];
    $changed = str_replace(['а', 'к'], ['о', 'н'], $text);
    echo $text. "<br>";
    echo $changed;
}
?>
<a href="index.html">Обратно</a>