<?php
$a=1;
$b=2;
if ($a>$b) {
    echo "a больше";
} elseif ($a<$b) {
    echo "b больше";
} elseif ($a=$b) {
    echo "Равны";
}
if (isset($_GET['number'])){
$number=$_GET['number'];
if ($number == 0) {
    echo "Равно 0";
} elseif ($number > 1) {
    echo "Больше 0";
} elseif ($number <2) {
    echo "Меньше 0";
}
}
if (isset($_GET['user'])){
$user_login = "misha";
$user_password=1234;
$user=$_GET['user'];
$password=$_GET['password'];
if($user_login == $user && $user_password==$password){
echo "Correct";
}
}
?>
<a href="index.html">Обратно</a>