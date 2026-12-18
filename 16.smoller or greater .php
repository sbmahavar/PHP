<?php
    $a = array(10, 23, 34, 56, 76, 2, 0, 78, 9, 10, -2, -7);
    for ($i = 0; $i < 12; $i++)
    {
        if ($a[$i] < 0)
            echo "<br> smaller than 0 : " . $a[$i];
        elseif ($a[$i] > 0)
            echo "<br> Greater than 0 : " . $a[$i];
        else
            echo "<br> Number is zero : " . $a[$i];
    }
    echo "<br>";
?>