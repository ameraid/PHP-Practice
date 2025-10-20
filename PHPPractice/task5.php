
<table border='1' cellpadding='10'>
<?php
for ($i = 4; $i <= 9; $i++) {  
    echo "<tr>";  
    for ($j = 4; $j <= 9; $j++) {  
for ($i = 1; $i <= 9; $i++) { 
        $result = $i * $j;
        if ($result < 40)  {
        echo '<td><font color=green>'.$i.'×'.$j.' = '.$result.'</td>';
        } elseif ($result > 75)  {
        echo '<td><font color=red><b>'.$i.'×'.$j.' = '.$result.'</b></td>';
        }
        else{
        echo '<td bgcolor="grey">'.$i.'×'.$j.' = '.$result.'</td>';
        }
}
}  
echo "</tr>";  
}  
?>
</table>
<a href="index.html">Обратно</a>