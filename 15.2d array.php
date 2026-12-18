<?php
    $a = array(
        array(12, 23, 34),
        array(45, 56, 67),
        array(78, 89, 12)
    );
    for ($i = 0; $i < 3; $i++)
    {
        for ($j = 0; $j < 3; $j++)
        {
            echo " " . $a[$i][$j];
        }
        echo "<br>";
    }
?>