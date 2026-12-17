<?php
    $a = 10;
    $b = 20;
    echo "<br> Before Swapping : " . $a . " " . $b;

    $tmp = $a;
    $a = $b;
    $b = $tmp;

    echo "<br> After Swapping : " . $a . " " . $b;
?>