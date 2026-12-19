<?php
// Write a program print two 3x3 matrix and addition of them

$a = array(array(1,2,3), array(4,5,6), array(7,8,9));
$b = array(array(9,8,7), array(6,5,4), array(3,2,1));

echo "<br> Matrix 1: <br>";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo "&nbsp; &nbsp;" . ($a[$i][$j]);
    }
    echo "<br>";
}

echo "<br> Matrix 2: <br>";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo "&nbsp; &nbsp;" . ($b[$i][$j]);
    }
    echo "<br>";
}

echo "<br> Addition of Matrix 1 and Matrix 2: <br>";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo "&nbsp; &nbsp;" . ($a[$i][$j] + $b[$i][$j]);
    }
    echo "<br>";
}
?>
