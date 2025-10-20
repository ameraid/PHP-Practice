<table>
<tr>
<?php
$x=4;
$y=9;
$num=$y+1;
for ($x; $x<$num; $x++) echo"<td>".pow($x,2)."</td>";
?>
</tr>
</table>
<table border='1' cellpadding='10'>
<?php
for ($i = 4; $i <= 9; $i++) {  
    echo "<tr>";  
    for ($j = 4; $j <= 9; $j++) {  
for ($i = 1; $i <= 9; $i++) { 
        $result = $i * $j;
        echo "<td>$i × $j = $result</td>"; 
}
}  
echo "</tr>";  
}  
?>
</table>
<a href="index.html">Обратно</a>